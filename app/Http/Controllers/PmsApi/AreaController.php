<?php

namespace App\Http\Controllers\PmsApi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\TblLocation;
use App\Models\TblArea;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Pagination\Paginator;
use App\helper\MasterHelper;
use App\Models\RuLocation;
use Illuminate\Support\Facades\Storage;
use DB;

class AreaController extends Controller{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){
        try {
            $query = TblArea::query();
            
            
            $query->leftJoin('tbl_location', 'tbl_location.id', '=', 'tbl_area.location_id');

            $query->leftJoin('tbl_states', 'tbl_states.id', '=', 'tbl_location.state_id');
            
            $query->select('tbl_area.*', 'tbl_states.name as state_name', 'tbl_location.location_name');
    
         
            if ($request->filled('search')) {
                $query->where('tbl_area.area_name', 'like', '%' . $request->search . '%');
            }
    
          
            if ($request->filled('status')) {
                $query->where('tbl_location.status', $request->status);
            } else {
                $query->whereIn('tbl_location.status', [0, 1]);
            }
    
         
            if ($request->filled('sortBy') && $request->filled('sortOrder')) {
                $query->orderBy($request->sortBy, $request->sortOrder);
            }
    
      
            $perPage = $request->get('take', 15);
            $data = $query->paginate($perPage);
    
            return response()->json([
                'status' => true,
                'data' => $data,
                'message' => 'Successfully Retrieved.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
   
        try {
            
            $validator = Validator::make($request->all(), [
                'area_name' => 'required',
                'state_id' => 'required',
                'location_id' => 'required',
            ]);


            if ($validator->fails()) {
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Fields are required',
                        'errors' => $validator->errors(),
                    ], 422);
            }

            $checkDuplicate = TblArea::where('state_id','=', $request->state_id)
                                ->where('location_id','=', $request->location_id)
                              ->where('area_name', '=', $request->area_name)
                              ->get();

            if($checkDuplicate->count() > 0){
                return response()->json([
                    'status' => false,
                    'message' => 'The area name has already been taken',
                    'errors' => $validator->errors(),
                ], 422);
            }
            
            $loc = new TblArea();
            $loc->state_id = $request->state_id;
            $loc->location_id = $request->location_id;
            $loc->area_name = $request->area_name;
            $loc->status           = $request->status;
            $loc->save();
            return response([
                'status' => true,
                'message' => 'Added Successfully'
            ], 200);

        } catch (\Exception $e) {

            // dd($e);
            return response([
                'status' => false,
                'message' => 'Error!, please try again later.'
            ], 400);
        }

        return response([
            'status' => false,
            'message' => 'Internal error, please try again later.'
        ], 401);
    }


    public function deleteImageLocation($id){
    
            $locations = TblLocation::find($id);
            $image = "public/location/".$locations->image;
            if(!empty($image)){
                if(Storage::delete($image)){
                    $locations->update(['image' => null]);
                    return response()->json([
                        'status' => true,
                        'message' => 'Successfully Deleted.'
                    ], 200);
    
                }
    
            }
    
        }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        //
        try {
           // $data = TblLocation::find($id);
           $data = TblArea::find($id);
            
            if ($data) {
                return response()->json([
                    'status' => true,
                    'data' => $data,
                    'message' => 'Successfully Retrive.'
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Something Went Wrong'
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error'
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {

            $data = TblArea::findOrFail($id);
            $validator = Validator::make($request->all(), [
                'area_name' => 'required',
                'state_id' => 'required',
                'location_id' => 'required',
            ]);


            if ($validator->fails()) {
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Fields are required',
                        'errors' => $validator->errors(),
                    ], 422);
            }

            $checkDuplicate = TblArea::where('state_id','=', $request->state_id)
                              ->where('location_id','=', $request->location_id)
                              ->where('area_name', '=', $request->area_name)
                              ->where('id','!=',$id)
                              ->get();
            if($checkDuplicate->count() > 0){
                return response()->json([
                    'status' => false,
                    'message' => 'The area name has already been taken',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $data->state_id = $request->state_id;
            $data->location_id = $request->location_id;
            $data->area_name = $request->area_name;
            $data->status           = $request->status;
            $data->save();

            return response()->json([
                'status' => true,
                'message' => 'Successfully Updated.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Update status the specified resource in storage.
     */

     public function updateStatus(Request $request, $id)
     {
         try {
             $data = TblArea::findOrFail($id);
             $request->validate([
                 'status' => 'required|boolean',
             ]);
             $data->status = $request->status;

             if ($data->save()) {
                 return response()->json([
                     'status' => true,
                     'message' => 'Status updated successfully'
                 ], 201);
             } else {
                 return response()->json([
                     'status' => false,
                     'message' => 'Something Went Wrong'
                 ], 400);
             }
         } catch (\Exception $e) {
             return response()->json([
                 'status' => false,
                 'message' => 'Internal Error',
                 'error' => $e->getMessage()
             ], 500);
         }
     }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try {
            $data = TblArea::findOrFail($id);
            if ($data) {
                $data->delete();
                return response()->json([
                    'status' => true,
                    'message' => 'Successfully Deleted.'
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'No record found'
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteMultipleRecord(Request $request){
        //
        try {
            $ids = $request->get('ids');

            if (!empty($ids)) {
                TblArea::whereIn('id', $ids)->delete();

                return response()->json([
                    'status' => true,
                    'message' => 'Successfully deleted selected records.',
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid or empty IDs provided.',
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getAreas(Request $request,$location_id){
        try{
             //$state_id= $request->state_id;
             $data = TblArea::where('status', 1)->where('location_id',$location_id)->get();
             return response()->json([
                 'status' => true,
                 'data' => $data,
                 'message' => 'Sucess'
             ], 200);
 
         }
         catch (\Exception $e) {
             return response()->json([
                 'status' => 'failed',
                 'message' => 'Internal Error'
             ], 500);
         }
 
     }

}
