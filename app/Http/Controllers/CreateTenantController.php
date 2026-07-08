<?php

// namespace App\Http\Controllers;

// use App\Models\Tenant;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Config;
// use Illuminate\Support\Facades\Artisan;
// class CreateTenantController extends Controller
// {
//     public function createTenant(Request $request){
//         $tenant = Tenant::create([
//             'company_name' => $request->company_name,
//             'db_name' => $request->db_name,
//             'domain_name' => $request->domain_name
//         ]);

//         $this->createTenantDatabase($tenant->database);

//         return response()->json([
//             'message' => 'Tenant database created successfully'
//         ]);
//     }

//     private function createTenantDatabase($dbName){
//         DB::statement("CREATE DATABASE `$dbName`");
//     }

//     public function migrateTenant($dbName){
//         config::set('database.connection.tenant.database', $dbName);

//         DB::purge('tenant');
//         DB::reconnect('tenant');

//         Artisan::call('migrate', [
//             '--database' => 'tenant',
//             '--path' => '/database/migrations/tenant'
//         ]);
//     }
// }
