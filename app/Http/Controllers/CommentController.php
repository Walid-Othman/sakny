<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\StoreReplyRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Sakan;
use App\Services\Sakan\CommentService;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Integer;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     */
    protected $commentService;
    public function __construct(CommentService $commentService){
        $this->commentService = $commentService;
    }

    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request, $sakan_id)
    {
        try{
        $data = $request->validated();
        $comment= $this->commentService->addCommentOrReply($sakan_id, $data);
        return response()->json(['message'=>'تم إضافة التعليق بنجاح', 
        'comment'=> new CommentResource($comment)
        ],201);
        }catch(\Exception $e){
            return response()->json([
                'error'=>'فشل إضافة التعليق',
                'message'=>$e->getMessage()     
            ],500);
        }
    }

    ////////////////////////////////////

    // public function replyComment(StoreReplyRequest $request, $comment_id){
    //     try{
    //         $data = $request->validated();
    //         $comment = $this->commentService->replyToComment($comment_id, $data);
    //         return response()->json(['message'=>'تم إضافة الرد بنجاح', 
    //         'reply'=> new CommentResource($comment)
    //         ],201);
    //         }catch(\Exception $e){
    //             return response()->json([
    //                 'error'=>'فشل إضافة الرد',
    //                 'message'=>$e->getMessage()     
    //             ],500);     
    //     }
    // }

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
    public function update(UpdateCommentRequest $request, string $id)
    {
        try{

            $data = $request->validated();
            $comment = $this->commentService->updateComment($id,$data);
            if(!$comment->wasChanged()){
            return response()->json([
            'message'=>'لم تحدث اي تعديلات علي التعليق',
            'comment'=> new CommentResource($comment)
            ]);
            }
            return response()->json([
            'message'=>'تم تعديل التعليق بنجاح',
            'comment'=> new CommentResource($comment)
            ]);
        }catch(\Exception $e){
            return response()->json(
                [
                'message'=>$e->getMessage(),
                ],$e->getCode()?:500
            );
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $this->commentService->deleteCommetn($id);
            return response()->json([
                'success'=>true,
                'message'=>'تم حذف التعليق بنجاح'
            ],200);
        }catch(\Exception $e){
            return response()->json([
            'message'=>$e->getMessage()
         ],$e->getCode()?:500);
        }
        
    }
}
