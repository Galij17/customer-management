<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // 1. List customer dengan search, filter, sort, dan pagination
    public function index(Request $request)
    {
        $query = Customer::query();

        // Pencarian berdasarkan nama, email, atau nomor telepon
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // Filter kelengkapan alamat
        $addressFilter = $request->query('address_filter');
        if ($addressFilter === 'filled') {
            $query->whereNotNull('address')->where('address', '!=', '');
        } elseif ($addressFilter === 'empty') {
            $query->where(function ($q) {
                $q->whereNull('address')->orWhere('address', '');
            });
        }

        // Pengurutan kolom (whitelist kolom aman)
        $allowedSorts = ['name', 'email', 'phone_number', 'created_at'];
        $sortBy = in_array($request->query('sort_by'), $allowedSorts)
            ? $request->query('sort_by')
            : 'created_at';
        $sortDir = $request->query('sort_dir') === 'asc' ? 'asc' : 'desc';

        $customers = $query->orderBy($sortBy, $sortDir)->paginate(10);

        return CustomerResource::collection($customers);
    }

    // 2. Tambah customer baru
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $customer = Customer::create($request->validated());

        return (new CustomerResource($customer))
            ->additional(['message' => 'Customer berhasil ditambahkan'])
            ->response()
            ->setStatusCode(201);
    }

    // 3. Detail salah satu customer
    public function show(Customer $customer): CustomerResource
    {
        return new CustomerResource($customer);
    }

    // 4. Update customer
    public function update(UpdateCustomerRequest $request, Customer $customer): CustomerResource
    {
        $customer->update($request->validated());

        return (new CustomerResource($customer))
            ->additional(['message' => 'Data customer berhasil diperbarui']);
    }

    // 5. Hapus customer
    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json([
            'message' => 'Customer berhasil dihapus',
        ], 200);
    }
}