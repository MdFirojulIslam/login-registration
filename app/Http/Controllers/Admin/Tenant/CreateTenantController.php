<?php

namespace App\Http\Controllers\Admin\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\TenantService;
use Illuminate\Http\Request;

class CreateTenantController extends Controller 
{
    protected $tenantService; 

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    public function createTenant(Request $request)
    {
        dd($request->all()); // Debugging: Check the incoming request data
        $tenant = Tenant::create([ 
            'company_name' => $request->company_name,
            'db_name' => $request->db_name,
            'domain_name' => $request->domain_name
        ]);

        $this->tenantService->createDatabase($tenant->db_name);
        $this->tenantService->migrate($tenant->db_name);

        return response()->json([
            'message' => 'Tenant created successfully'
        ]);
    }
} 