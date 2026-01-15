<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Patient;
use App\Enums\RolesEnum;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use App\Http\Resources\PatientResource;
use Illuminate\Support\Facades\Validator;
use App\Notifications\WelcomeNotification;
use App\Services\MDI\Partners\Patient as MDIPatient;

class PatientController extends Controller
{
    use ApiResponse;

    public function index()
    {

        if(!in_array(auth()->user()->role->key, ['admin'])){
            return abort(401);
        }


        $breadCrumbItems = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Patients'],
        ];

        $pageAttributes = [
            'title' => 'Patients'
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

        $users = User::whereHas('role', function ($q) {
            $q->where('key', RolesEnum::patient);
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
            'gender' => 'Gender',
            // 'phone' => 'Phone',
            'status' => 'Status',
            // 'actions' => 'Actions'
        ];
        $tableData = [];
        foreach ($users as $key => $user) {
            $tableData[$key]['id'] = $user->id;
            foreach (array_keys($tableColumns) as $column) {
                switch ($column) {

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

                        $tableData[$key][$column] = '<span class="' . $status[$user->status]['class'] . '">' . $status[$user->status]['label'] . '</span>';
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

        if (request()->ajax()) {
            $json = [
                'filters' => view('partials.pagination.filters', compact('filters', 'totalRecords'))->render(),
                'links' => view('partials.pagination.links', ['data' => $users])->render(),
                'table' => view('partials.pagination.table', compact('tableColumns', 'tableData'))->render(),
                'results' => $users
            ];
            return $this->success($json, 'Patients fetched successfully');
        }

        return view('users.patients.list', compact('breadCrumbItems', 'pageAttributes', 'filters', 'users', 'tableColumns', 'tableData', 'totalRecords'));
    }

    private function getActions($id, ...$events)
    {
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


    /**
     * This function is use form paitent profile create only for web
     *
     */
    public function completeProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required'
        ], [
            'required' => 'The :attribute is required'
        ]);

        if ($validator->fails()) {
            abort(401);
        }

        $token = $request->input('token');

        $decodeToken = json_decode(Crypt::decrypt($token));
        // Get the current timestamp
        $currentTimestamp = Carbon::now()->timestamp;

        // Check if the token has expired
        if (!$decodeToken || isset($decodeToken->exp) && $decodeToken->exp < $currentTimestamp) {
            // Handle the case where the token is expired
            abort(401);
        }

        $user = User::find($decodeToken->uid);

        if (!$user) {
            abort(401);
        }

        $pageAttributes = [
            'title' => 'Complete Your Profile'
        ];

        return view('users.patients.complete-profile-form', compact('pageAttributes', 'user', 'token'));
    }

    // updatePatientProfileAndCreatePatientOnMDI
    public function updatePatientProfileAndCreatePatientOnMDI(Request $request)
    {
        try {
            return DB::transaction(function () use ($request) {

                $ageThreshold = 18; // This is an example, adjust as needed

                // Define validation rules and custom messages
                $rules = [
                    'user_id' => 'required',
                    'first_name' => 'nullable|string|min:2|max:35',
                    'last_name' => 'nullable|string|min:2|max:35',
                    'password' => 'required|string|min:8',
                    'phone_number' => 'nullable|string|max:25',
                    'avatar' => 'nullable|string',
                    'address.address1' => 'nullable|string|max:35',
                    'address.address2' => 'nullable|string|max:35',
                    'address.city' => 'nullable|string|max:35',
                    'address.state' => 'nullable|string|max:35',
                    'address.zipcode' => 'nullable|string|max:10',
                    'address.country' => 'nullable|string|size:2',
                    'gender' => 'nullable|integer|in:0,1,2,9',
                    'dob' => 'nullable|date_format:m-d-Y|before:today',
                    'weight' => [
                        'nullable',
                        'numeric',
                        'min:0',
                        'max:999',
                        function ($attribute, $value, $fail) use ($request, $ageThreshold) {
                            if ($this->isUnderage($request->input('dob'), $ageThreshold) && is_null($value)) {
                                $fail('The ' . $attribute . ' field is required if the patient is underage.');
                            }
                        },
                    ],
                    'height' => [
                        'nullable',
                        'integer',
                        'min:0',
                        'max:300',
                        function ($attribute, $value, $fail) use ($request, $ageThreshold) {
                            if ($this->isUnderage($request->input('dob'), $ageThreshold) && is_null($value)) {
                                $fail('The ' . $attribute . ' field is required if the patient is underage.');
                            }
                        },
                    ],
                ];

                $messages = [
                    'required' => 'The :attribute is required',
                    'string' => 'The :attribute must be a valid string',
                    'min' => 'The :attribute must be at least :min characters',
                    'max' => 'The :attribute may not be greater than :max characters',
                    'integer' => 'The :attribute must be an integer',
                    'in' => 'The :attribute must be one of the following values: :values',
                    'numeric' => 'The :attribute must be a numeric value',
                    'date' => 'The :attribute must be a valid date',
                    'before' => 'The :attribute must be a date before today',
                    'gender.in' => 'The gender must be one of the following values: 0 (Not known), 1 (Male), 2 (Female), 9 (Not applicable)',
                    'address.country.size' => 'Country \':input\' is unknown. Try using a 2-character alphanumeric country code instead, such as \'US\', \'EG\', or \'GB\'. A full list of country codes is available at https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements',
                ];

                // Validate the request data
                $validator = Validator::make($request->all(), $rules, $messages);

                if ($validator->fails()) {
                    return $this->error($validator->errors(), $validator->errors()->first(), 422);
                }

                $user = User::find($request->user_id);
                if(!$user){
                    return $this->error([], 'User not found', 404);
                }

                // Prepare user data
                $user->first_name = $request->input('first_name');
                $user->last_name = $request->input('last_name');
                $user->password = $request->input('password');
                $user->phone = $request->input('phone_number');
                $user->avatar = $request->input('avatar');
                $user->address1 = $request->input('address.address1');
                $user->address2 = $request->input('address.address2');
                $user->city = $request->input('address.city');
                $user->state = $request->input('address.state');
                $user->zip = $request->input('address.zipcode');
                $user->country = $request->input('address.country');
                $user->gender = $request->input('gender');
                $user->weight = $request->input('weight');
                $user->height = $request->input('height');
                $user->dob = Carbon::createFromFormat('m-d-Y', $request->input('dob'))->format('Y-m-d');
                $user->is_completed = true;
                $user->email_verified_at = now();
                $user->save();

                // Create patient on MDI
                $patientData = [
                    'first_name' => $request->input('first_name'),
                    'last_name' => $request->input('last_name'),
                    'gender' => $request->input('gender'),
                    'date_of_birth' => Carbon::createFromFormat('m-d-Y', $request->input('dob'))->format('Y-m-d'),
                    'phone_number' => $request->input('phone_number'),
                    'phone_type' => $request->input('phone_type'),
                    'email' => $user->email, // Assuming email is in User model
                    'address' => [
                        'address' => $request->input('address.address1'),
                        'address2' => $request->input('address.address2'),
                        'city' => $request->input('address.city'),
                        'state' => $request->input('address.state'),
                        'zip_code' => $request->input('address.zipcode'),
                        'country' => $request->input('address.country'),
                    ],
                    'weight' => $request->input('weight'),
                    'height' => $request->input('height'),
                ];

                $mdiPatient = new MDIPatient();
                $patientResponse = $mdiPatient->create($patientData);

                if (!$patientResponse['success']) {
                    return $this->error($patientResponse, 'Patient not register on MDI, please contact admin.', 500);
                }

                // Create patient record in the local database
                $patient = Patient::where('User_id', $user->id)->first();
                if(!$patient){
                    Patient::create([
                        'user_id' => $user->id,
                        'patient_id' => $patientResponse['data']['patient_id']
                    ]);
                } else {
                    $patient->patient_id = $patientResponse['data']['patient_id'];
                    $patient->save();
                }


                $user->load('patient');
                $user->notify(new WelcomeNotification($user));

                return $this->success([
                    'user' => new PatientResource($user),
                ], 'Profile updated successfully');

            });
        } catch (\Exception $e) {
            return $this->exception($e, $e->getMessage());
        }
    }

    private function isUnderage($dob, $ageThreshold)
    {
        $dob = Carbon::parse($dob);
        $age = $dob->diffInYears(Carbon::now());

        return $age < $ageThreshold;
    }
}
