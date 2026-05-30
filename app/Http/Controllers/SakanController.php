<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSakanRequest;
use App\Http\Requests\UpdateSakanRequest;
use App\Http\Resources\SakanResource;
use App\Services\Sakan\SakanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\HttpCache\Store;

class SakanController extends Controller
{
    protected  $sakanService;
    /**
     * Display a listing of the resource.
     */
    public function __construct(SakanService $sakanService){
         $this->sakanService = $sakanService;
    }
    public function index()
    {
        try{
            $sakans = $this->sakanService->getSakan();
            return response()->json([
                'data'=> SakanResource::collection($sakans)
            ],200);

        }Catch(\Exception $e){
          if ($e->getMessage() == "EmptyData") {
            return response()->json(['message' => 'لا يوجد سكنات حالياً'], 404);
        }
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSakanRequest $request)
    {
        try {
        $data = $request->validated();
        $user_id = Auth::id();
        $data['user_id'] = $user_id;
        $sakan = $this->sakanService->createSakan($data,$request);
        return response()->json([
            'message' => 'Sakan created successfully',
            'data' => new \App\Http\Resources\SakanResource($sakan)
        ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create Sakan',
                'error' => $e->getMessage()
            ], 500);
        }
      
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
              $sakan = $this->sakanService->getSakanById($id);
              return response()->json([
                'data'=>new \App\Http\Resources\SakanResource($sakan)
              ],200);
        }catch(\Exception $e){
            return response()->json([
                'message'=>'السكن غير موجود',
                'error'=>$e->getMessage()                   
            ],404 );
        }
      
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSakanRequest $request, string $id)
    {
        try{
            $data = $request->validated();
          $task = $this->sakanService->updateSakan($id,$data,$request);
          if($task->wasChanged()){
            return response()->json([
                'message' => 'Sakan updated successfully',
                'data' => new \App\Http\Resources\SakanResource($task)  
            ], 200);
          }else{
            return response()->json([
                'message' => 'No changes detected',
                'data' => new \App\Http\Resources\SakanResource($task)
            ], 200);
          }
        }catch(\Exception $e){
            return response()->json([
                'message' => 'حدث خطأ أثناء التحديث',
                'error' => $e->getMessage()
            ], 404);
        }
      
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
           $this->sakanService->DeleteSakan($id);
           return response()->json(['message'=>'تم حذف السكن بنجاح'],200);
        }catch(\Exception $e){
            if($e->getMessage() == 'SakanNotFound'){
                return response()->json(['message'=>'السكن غير موجود'],404);
            }
        }
        
        
    }

    Public function filter(Request $request){
        try{

            $filters = $request->all();
            $sakan = $this->sakanService->getSakanbyfilter($filters);
            if($sakan->isEmpty()){
                return response()->json([
                    'message'=>'لا يوجد سكنات مطابقة للمعايير المحددة'
                ],404);
            }   
            return response()->json([
                'data'=> new \App\Http\Resources\SakanResource($sakan)
            ],200);
        }catch(\Exception $e){
            return response()->json([
                'message'=>'حدث خطأ أثناء جلب البيانات',
                'error'=>$e->getMessage()
            ],500);
        }
    }
}
