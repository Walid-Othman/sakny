<?php
namespace App\Services\Sakan;

use App\Models\Image;
use Illuminate\Support\Facades\Storage;

class UploadImageFile {

public function uploadImage($request,$inputName,$folder,$model){

if($request->hasFile($inputName)){
   $files = $request->file($inputName);

   $files = is_array($files)?$files:[$files];

   foreach($files as $file){

    $path = $file->store($folder,'public');

   $model->images()->create([
        'image_path'=>$path
    ]);
   }
}}


public function update($request,$inputName,$folder,$model){

if($request->hasFile($inputName)){

   $this->deleteImages($model);
   
   $files = $request->file($inputName);

   $files = is_array($files)?$files:[$files];

   foreach($files as $file){

    $path = $file->store($folder,'public');

   $model->images()->create([
        'image_path'=>$path
    ]);
   }
}}

public function deleteImages($model){
$images = $model->images;
if($images instanceof \Illuminate\Database\Eloquent\Collection){
   foreach($images as $image){
      $this->removeFileAndRecord($image);
   }
   }elseif($images){
      $this->removeFileAndRecord($images);
}
}

public function removeFileAndRecord ($image){
   if(Storage::disk('public')->exists($image->image_path)){
      Storage::disk('public')->delete($image->image_path);
   }
   $image->delete();
}

}