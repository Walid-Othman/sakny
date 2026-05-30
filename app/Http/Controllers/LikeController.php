<?php

namespace App\Http\Controllers;

use App\Http\Requests\LikeRequest;
use App\Services\Sakan\LikeService;
use Illuminate\Http\Request;

class LikeController extends Controller

{

protected $likeService;
    public function __construct(LikeService $likeService)
    {
        $this->likeService = $likeService;
    }

    public function Like($id ,LikeRequest $request ){
     $data = $request->validated();
    try{
        $like = $this->likeService->AddLike($id,$data);
        return response()->json(['like'=>$like],201);
    }catch(\Exception $e){
    
    return response()->json(['message'=>$e->getMessage()],500);

    }

    }

}
