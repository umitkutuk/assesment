<?php

namespace App\Http\Controllers;

use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request)
    {
        $perPage = $request->input('perPage');

        $customers = Customer::orderBy('created_at', 'desc')->paginate($perPage);

        return CustomerResource::collection($customers);
    }
}
