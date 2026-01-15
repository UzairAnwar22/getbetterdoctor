<?php
namespace App\Http\Controllers;
use App\Services\PharmacyHub\PharmacyHub;
use App\Models\Order;
use App\Models\User;
use App\Traits\ApiResponse;
use App\Models\Medication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller {
    use ApiResponse;

    public function index() {
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'All Orders'],
        ];

        $pageAttributes = [
            'title' => 'All Orders'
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


        $orders = Order::orderBy('created_at', $order_by['created_at']['direction']);
        $orders->with('supply_option.usageFrequency.dose.medication');

        if(!in_array(auth()->user()->role->key, ['admin'])){
            $orders = $orders->where('user_id', auth()->user()->id);
        }

        $orders = $orders->paginate($filters['limit']);

        $totalRecords = $orders->total();

        if(request()->ajax()){
            $json = [
                'filters' => view('partials.pagination.filters', compact('filters', 'totalRecords'))->render(),
                'links' => view('partials.pagination.links', ['data' => $orders])->render(),
                'table' => view('partials.pagination.card', ['orders' => $orders, 'tab' => 'orders'])->render(),
                'results' => $orders
            ];

            return $this->success($json, 'Orders fetched successfully');
        }

        return view('orders.list', compact('breadCrumbItems', 'pageAttributes', 'filters', 'orders', 'totalRecords'));
    }

    public function ActiveOrder(){

        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Active Orders'],
        ];

        $pageAttributes = [
            'title' => 'Active Orders'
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

        $orders = Order::orderBy('created_at', $order_by['created_at']['direction']);

        // where order_status is active or hold
        $orders = $orders->whereIn(DB::raw('LOWER(order_status)'), ['active', 'hold']);

        if (!in_array(auth()->user()->role->key, ['admin'])) {
            $orders = $orders->where('user_id', auth()->user()->id);
        }

        // Include order details and join medications to get product details
        $orders = $orders->with('supply_option.usageFrequency.dose.medication');
        $orders = $orders->paginate($filters['limit']);

        $totalRecords = $orders->total();

        if (request()->ajax()) {
            $json = [
                'filters' => view('partials.pagination.filters', compact('filters', 'totalRecords'))->render(),
                'links' => view('partials.pagination.links', ['data' => $orders])->render(),
                'table' => view('partials.pagination.card', ['orders' => $orders, 'tab' => 'active-orders'])->render(),
                'results' => $orders,
            ];

            return $this->success($json, 'Orders fetched successfully');
        }

        return view('orders.view', compact('breadCrumbItems', 'pageAttributes', 'filters', 'orders', 'totalRecords'));
    }

    public function pendingOrders() {
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Pending Orders'],
        ];

        $pageAttributes = [
            'title' => 'Pending Orders'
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

        $orders = Order::orderBy('created_at', $order_by['created_at']['direction']);
        $orders->with('supply_option.usageFrequency.dose.medication');
        $orders->where(DB::raw('LOWER(order_status)'), 'pending');

        if(!in_array(auth()->user()->role->key, ['admin'])){
            $orders = $orders->where('user_id', auth()->user()->id);
        }

        $orders = $orders->paginate($filters['limit']);

        $totalRecords = $orders->total();

        if(request()->ajax()){
            $json = [
                'filters' => view('partials.pagination.filters', compact('filters', 'totalRecords'))->render(),
                'links' => view('partials.pagination.links', ['data' => $orders])->render(),
                'table' => view('partials.pagination.card', ['orders' => $orders, 'tab' => 'orders'])->render(),
                'results' => $orders
            ];

            return $this->success($json, 'Orders fetched successfully');
        }

        return view('orders.list', compact('breadCrumbItems', 'pageAttributes', 'filters', 'orders', 'totalRecords'));
    }

    public function cancelledOrders() {
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Cancelled Orders'],
        ];

        $pageAttributes = [
            'title' => 'Cancelled Orders'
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

        $orders = Order::orderBy('created_at', $order_by['created_at']['direction']);

        // where order_status is cancelled
        $orders = $orders->where(DB::raw('LOWER(order_status)'), 'cancelled');

        if (!in_array(auth()->user()->role->key, ['admin'])) {
            $orders = $orders->where('user_id', auth()->user()->id);
        }

        // Include order details and join medications to get product details
        $orders = $orders->with('supply_option.usageFrequency.dose.medication');
        $orders = $orders->paginate($filters['limit']);

        $totalRecords = $orders->total();

        if (request()->ajax()) {
            $json = [
                'filters' => view('partials.pagination.filters', compact('filters', 'totalRecords'))->render(),
                'links' => view('partials.pagination.links', ['data' => $orders])->render(),
                'table' => view('partials.pagination.card', ['orders' => $orders, 'tab' => 'active-orders'])->render(),
                'results' => $orders,
            ];

            return $this->success($json, 'Orders fetched successfully');
        }

        return view('orders.cancelled', compact('breadCrumbItems', 'pageAttributes', 'filters', 'orders', 'totalRecords'));
    }

    private function getActions($id, ...$events) {
        $actions = [];

        // Edit Event
        // $actions[] = do_table_action(
        //     'Edit',
        //     'ri-pencil-line mx-1',
        //     [
        //         'href' => route('accounts.patient.edit', $id),
        //     ]
        // );

        $actions[] = do_table_action(
            'View',
            'ri-eye-line mx-1',
            [
                'href' => route('order.view', $id),
            ]
        );

        // Delete Event
        // $actions[] = do_table_action(
        //     'Delete',
        //     'ri-delete-bin-7-fill mx-1',
        //     [
        //         'href' => route('accounts.patient.delete', $id),
        //     ]
        // );

        return implode('', $actions);
    }

    public function show(Order $order){
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Orders', 'url' => route('order')],
            ['label' => 'Order Detail'],
        ];

        $pageAttributes = [
            'title' => 'Order Detail'
        ];

        $payment_status = [
            '0' => ['label' => 'Declined', 'class' => 'bg-soft-danger'],
            '1' => ['label' => 'Paid', 'class' => 'bg-soft-success'],
            '2' => ['label' => 'Pre Auth', 'class' => 'bg-soft-info']
        ];

        $order->payment_status = isset($payment_status[$order->payment_status]) ? '<span class="badge '.$payment_status[$order->payment_status]['class'].'">'.$payment_status[$order->payment_status]['label'].'</span>' : '';

        $order_status = [
            'pending' => ['label' => 'Pending', 'class' => 'bg-warning'],
            'active' => ['label' => 'Active', 'class' => 'bg-soft-success'],
            'hold' => ['label' => 'Hold', 'class' => 'bg-soft-danger'],
        ];

        $orderStatusKey = strtolower($order->order_status);

        $order->order_status = isset($order_status[$orderStatusKey]) ? '<span class="badge '.$order_status[$orderStatusKey]['class'].'">'.$order_status[$orderStatusKey]['label'].'</span>' : '';

        $order->total_amount = '$' . number_format($order->total_amount, 2);


        $items = json_decode($order->data, true)['items'];
        $product = Medication::find($items[0]['product_id']);

        // dd($product, $order);
        return view('orders.orderdetail', compact('breadCrumbItems', 'pageAttributes', 'order', 'product'));
    }

    public function updateAddress(Request $request)
    {
        DB :: beginTransaction();
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zipcode' => 'required',
        ],
        [
            'order_id.required' => 'Order ID is required',
            'order_id.exists' => 'Order ID does not exist',
            'address.required' => 'Address is required',
            'country.required' => 'Country is required',
            'city.required' => 'City is required',
            'state.required' => 'State is required',
            'zipcode.required' => 'Zip code is required',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        try{
            $order = Order::find($request->input('order_id'));
            $order->address = $request->input('address');
            $order->address2 = $request->input('address2');
            $order->country = $request->input('country');
            $order->city = $request->input('city');
            $order->state = $request->input('state');
            $order->zipcode = $request->input('zipcode');

            if ($order->save()) {
                DB::commit();
                return response()->json(['success' => true]);
            } else {
                DB::rollBack();
                return response()->json(['success' => false]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function toggleOrderStatus(Request $request)
    {
        $orderId = $request->input('order_id');
        $order = Order::find($orderId);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found.']);
        }

        $newStatus = $request->input('status');  // "hold" or "active"

        if (in_array($newStatus, ['hold', 'active'])) {
            $order->order_status = $newStatus;

            if ($order->save()) {
                $pharmacyHub = new PharmacyHub();

                $togglepharmacyHubHoldStatusAPI = $pharmacyHub->toggleHoldStatus($orderId, $newStatus);

                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false]);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid status.']);
        }
    }

    public function toggleOrderCancelStatus(Request $request) {
        try {
            $orderId = $request->input('order_id');
            $order = Order::find($orderId);

            $reason = $request->input('reason') || 'Testing';

            if (!$order) {
                return response()->json(['success' => false, 'message' => 'Order not found.']);
            }

            $order->order_status = 'cancelled';

            if ($order->save()) {
                $patient = User::find($order->user_id);

                $pharmacyHub = new PharmacyHub();

                $togglepharmacyHubCancelStatusAPI = $pharmacyHub->toggleCancelStatus($order, $patient);

                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false]);
            }
        } catch (\Exception $e) {
            // Log and handle request exception
            return response()->json(['success' => false]);
        }
    }
    
    public function updateShipmentDate(Request $request) {
        try {
            $orderId = $request->input('order_id');
            
            $order = Order::find($orderId);
            
            if (!$order) {
                return response()->json(['success' => false, 'message' => 'Order not found.']);
            }

            $updatedShipmentDate = date('Y-m-d', strtotime($request->input('shipment_date')));
            
            $order->shipment_date = $updatedShipmentDate;
            
            if ($order->save()) {
                return response()->json(['success' => true, 'order' => $order]);
            } else {
                return response()->json(['success' => false]);
            }
        } catch (\Exception $e) {
            // Log and handle request exception
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}