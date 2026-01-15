<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Transaction;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    use ApiResponse;

    public function index(){

        if(!in_array(auth()->user()->role->key, ['admin'])){
            return abort(401);
        }

        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Transactions'],
        ];

        $pageAttributes = [
            'title' => 'Transactions'
        ];

        $filters = [
            'limit' => request()->input('limit', 10),
            'search' => request()->input('search', false),
            'orderby' => request()->input('orderby', 'created_at:desc'),
        ];

        $order_by = [];
        foreach (explode(',', $filters['orderby']) as $orderBy) {
            list($column, $direction) = explode(':', $orderBy);
            $order_by[$column] = [
                'column' => $column,
                'direction' => $direction,
            ];
        }

        $transactions = Transaction::orderBy('created_at', $order_by['created_at']['direction']);
        $transactions = $transactions->paginate($filters['limit']);

        $arrows = [
            'asc' => 'ri-arrow-up-line',
            'desc' => 'ri-arrow-down-line'
        ];

        $name_direction = $order_by['created_at']['direction'];

        $tableColumns = [
            'id' => 'TRX ID',
            'customer_name' => 'Customer Name',
            'card_holder_name' => 'Cardholder Name',
            'card_no' => 'Card No',
            'amount' => 'Amount',
            'response_status' => 'Response Status',
            'created_at' => 'Created At',
        ];
        $tableData = [];
        foreach($transactions as $key => $transaction){
            $tableData[$key]['id'] = $transaction->id;
            foreach(array_keys($tableColumns) as $column){
                switch ($column){

                    case 'id':
                        $tableData[$key][$column] = str_pad($transaction->id, 6, '0', STR_PAD_LEFT);
                        break;

                    case 'card_holder_name':
                        $tableData[$key][$column] = $transaction->cardholder_name;
                        break;

                    case 'card_no':

                        // Define card image mapping
                        $cardImages = [
                            'visa' => 'https://img.icons8.com/color/48/visa.png',
                            'mastercard' => 'https://img.icons8.com/color/48/mastercard.png',
                            'amex' => 'https://img.icons8.com/color/48/amex.png',
                            'discover' => 'https://img.icons8.com/color/48/discover.png',
                        ];

                        // Get the card type from the transaction
                        $cardType = Str::lower($transaction->card_type); // Assuming this is the property that holds the card type

                        // Get the image URL based on the card type
                        $cardImage = isset($cardImages[$cardType]) ? $cardImages[$cardType] : ''; // Fallback to a default image if card type is not recognized

                        $tableData[$key][$column] = '<div class="flex items-center">'.(($cardImage ? '<img src="' . $cardImage . '" alt="' . $cardType . '" style="height:20px; width:auto; margin-right:5px;">' : '') . '•••• '.$transaction->card_number_last4).'</div>';

                        break;

                    case 'amount':
                        $tableData[$key][$column] = '$'.number_format($transaction->amount, 2);
                        break;

                    case 'response_status':

                        $messages = [
                            '0' => [
                                'label' => 'Declined',
                                'class' => 'bg-soft-danger'
                            ],
                            '1' => [
                                'label' => 'Approved',
                                'class' => 'bg-soft-success'
                            ],
                            '2' => [
                                'label' => 'Pending',
                                'class' => 'bg-soft-info'
                            ],
                        ];

                        $message = isset($messages[$transaction->status]) ? '<span data-toggle="tooltip" title="'.$transaction->status_message.'" class="badge '.$messages[$transaction->status]['class'].'">'.$messages[$transaction->status]['label'].'</span>' : '';


                        $tableData[$key][$column] = $message;
                        break;


                    case 'created_at':
                    case 'updated_at':
                        $tableData[$key][$column] = date('d/m/Y', strtotime($transaction->$column));
                        break;

                    default:
                        $tableData[$key][$column] = $transaction->$column;
                        break;

                }
            }
        }

        $totalRecords = $transactions->total();

        if(request()->ajax()){
            $json = [
                'filters' => view('partials.pagination.filters', compact('filters', 'totalRecords'))->render(),
                'links' => view('partials.pagination.links', ['data' => $transactions])->render(),
                'table' => view('partials.pagination.table', compact('tableColumns', 'tableData'))->render(),
                'results' => $transactions
            ];
            return $this->success($json, 'Transactions fetched successfully');
        }

        return view('transactions.list', compact('breadCrumbItems', 'pageAttributes', 'filters', 'transactions', 'tableColumns', 'tableData', 'totalRecords'));

    }

    private function getActions($id, ...$events) {
        $actions = [];

        // Edit Event
        $actions[] = do_table_action(
            'Edit',
            'ri-pencil-line mx-1',
            [
                'href' => route('accounts.patient.edit', $id),
            ]
        );

        // Delete Event
        $actions[] = do_table_action(
            'Delete',
            'ri-delete-bin-7-fill mx-1',
            [
                'href' => route('accounts.patient.delete', $id),
            ]
        );

        return implode('', $actions);
    }

}
