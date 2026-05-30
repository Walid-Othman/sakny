<?php
namespace App\Services\Sakan;
use App\Models\Sakan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\Sakan\UploadImageFile;

class SakanService{
protected $uploadImage;
   public function __construct(UploadImageFile $uploadImage)
   {
    $this->uploadImage = $uploadImage;
   }

    public function createSakan(array $data,$request){
       $sakan =   Sakan::create([
            'name'=>$data['name'],
            'user_id'=>$data['user_id'],
            'governorate'=>$data['governorate'],
            'city'=>$data['city'],
            'street'=>$data['street'],
            'price'=>$data['price'],
            'type'=>$data['type'],
        ]);
        $this->uploadImage->uploadImage($request,'images','sakan_images',$sakan);
        return $sakan->load('images');
    }

    public function getSakan(){
      $sakan = Sakan::all();
    if($sakan->isEmpty()){
        throw new \Exception('EmptyData');    
    }
    return $sakan;
}

public function DeleteSakan($id){
    $user_id = Auth::id();
    $sakan = Sakan::where('id',$id)->where('user_id',$user_id)->first();
    if(!$sakan){
        throw new \Exception('SakanNotFound');
    }
    return DB::transaction(function () use($sakan){
        $this->uploadImage->deleteImages($sakan);
       return $sakan->delete();
    });
   
}

public function getSakanById($id){
    $Sakan = Sakan::findOrFail($id);
    if(!$Sakan){
        throw new \Exception('السكن غير موجود');
    }
    return $Sakan;
}

public function updateSakan($id, array $data, $request){
    $user_id = Auth::id();
    $sakan = Sakan::where(['id'=>$id,'user_id'=>$user_id])->first();
    if(!$sakan){
        throw new \Exception('السكن غير موجود أو ليس لديك الصلاحية لتعديله');
    }
   return DB::transaction(function () use($data,$sakan,$request){
    $this->uploadImage->update($request,'images','sakan_images',$sakan);
  $sakan->update($data);
 return $sakan;
    });
  
}

 public function getSakanbyfilter(array $filters = []){
    $query = Sakan::query();
    if(!empty($filters['city'])){
        $query->where('governorate', 'like', '%' . $filters['city'] . '%');
    }
    if(!empty($filters['max_price'])){
        $query->where('price', '<=', $filters['max_price']);
    }
    if(!empty($filters['min_price'])){
        $query->where('price', '>=', $filters['min_price']);
    }
   return $query->get();
 }
}