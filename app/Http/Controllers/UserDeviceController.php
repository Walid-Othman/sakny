<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDeviceRequest;
use App\Services\Sakan\UserDevicesService;
use Illuminate\Http\Request;

class UserDeviceController extends Controller
{
   protected $userDevicesService;
    
    public function __construct(UserDevicesService $userDevicesService)
    {
          $this->userDevicesService = $userDevicesService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDeviceRequest $request)
    {
        $data = $request->validated();
        try{
            $tokenDevice = $this->userDevicesService->StoreToTokenFcm($data);
            return response()->json([
                'message'=>'تم حفظ التكون بنجاح',
                'token'=>$tokenDevice
            ]);
        }catch(\Exception $e ){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
