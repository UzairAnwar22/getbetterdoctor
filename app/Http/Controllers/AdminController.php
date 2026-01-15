<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Enums\RolesEnum;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    use ApiResponse;

    public function index(){

        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Admins'],
        ];

        $pageAttributes = [
            'title' => 'Admins'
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

        $users = User::whereHas('role', function($q){
            $q->where('key', RolesEnum::admin);
        })
        ->orderBy('created_at', $order_by['created_at']['direction'])
        ->paginate($filters['limit']);



        $arrows = [
            'asc' => 'ri-arrow-up-line',
            'desc' => 'ri-arrow-down-line'
        ];

        $name_direction = $order_by['created_at']['direction'];

        $tableColumns = [
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'status' => 'Status',
            'created_at' => 'Created At',
            // 'actions' => 'Actions'
        ];
        $tableData = [];
        foreach($users as $key => $user){
            $tableData[$key]['id'] = $user->id;
            foreach(array_keys($tableColumns) as $column){
                switch ($column){

                    case 'name':
                        $tableData[$key][$column] = $user->name;
                        break;

                    case 'status':

                        $status = [
                            'active' => [
                                'label' => 'Active',
                                'class' => 'badge bg-success'
                            ],
                            'inactive' => [
                                'label' => 'Inactive',
                                'class' => 'badge bg-danger'
                            ]
                        ];

                        $tableData[$key][$column] = '<span class="'.$status[$user->status]['class'].'">'.$status[$user->status]['label'].'</span>';
                        break;

                    case 'created_at':
                    case 'updated_at':
                        $tableData[$key][$column] = date('d/m/Y', strtotime($user->$column));
                        break;

                    case 'actions':
                        // $tableData[$key][$column] = $this->getActions($user->id);
                        $tableData[$key][$column] = '';
                        break;

                    default:
                        $tableData[$key][$column] = $user->$column;
                        break;

                }
            }
        }

        $totalRecords = $users->total();

        if(request()->ajax()){
            $json = [
                'filters' => view('partials.pagination.filters', compact('filters', 'totalRecords'))->render(),
                'links' => view('partials.pagination.links', ['data' => $users])->render(),
                'table' => view('partials.pagination.table', compact('tableColumns', 'tableData'))->render(),
                'results' => $users
            ];
            return $this->success($json, 'Admins fetched successfully');
        }

        return view('users.admins.list', compact('breadCrumbItems', 'pageAttributes', 'filters', 'users', 'tableColumns', 'tableData', 'totalRecords'));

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

    public function create()
    {
        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Admins', 'url' => route('accounts.admin')],
            ['label' => 'Create New Admin'],
        ];

        $pageAttributes = [
            'title' => 'Create New Admin'
        ];

        $isEdit = false;
        $showBack = true;

        return view('users.admins.form', compact('breadCrumbItems', 'pageAttributes', 'isEdit', 'showBack'));
    }

    public function store(Request $request) {
        DB::beginTransaction();

        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8|max:32',
                'phone' => 'required|min:10',
            ], [
                'required' => 'The :attribute field is required.',
                'email' => 'The :attribute must be a valid email address.',
                'unique' => 'The :attribute has already been taken.',
                'min' => 'The :attribute must be at least :min characters.',
                'max' => 'The :attribute may not be greater than :max characters.',
            ]);

            if ($validator->fails()) {
                return $this->error($validator->errors(), $validator->errors()->first(), 422);
            }

            $name = Str::of($request->input('name'))->explode(' ');
            $first_name = $name->first();
            $last_name = $name->count() > 1 ? $name->slice(1)->implode(' ') : '';


            // Assuming User is the model for users table
            $user = new User();
            $user->role_id = RolesEnum::admin;
            $user->first_name = $first_name;
            $user->last_name = $last_name;

            // Generate a unique username
            $baseUsername = Str::slug($first_name . ' ' . $last_name);
            $username = $baseUsername;
            $counter = 1;

            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            $user->username = $username;
            $user->email = $request->input('email');
            $user->password = bcrypt($request->input('password'));
            $user->phone = $request->input('phone');

            $user->address1 = $request->input('address1');
            $user->city = $request->input('city');
            $user->state = $request->input('state');
            $user->zip = $request->input('zip');
            $user->npi = $request->input('npi');
            $user->ssn = $request->input('ssn');

            $user->save();

            DB::commit();

            return $this->success($user, 'User created successfully', 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->exception($e, $e->getMessage());
        }
    }


}
