<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{
    public function index(Request $request){

        if($request->ajax()){

            $startDate = $request->startDate ?? null ;
            $endDate = $request->endDate ?? null ;
            
            $users = User::query();

            if($startDate && $endDate){
                $users->whereBetween('created_at',[ $startDate, $endDate]);
            }



            return DataTables::eloquent($users)
                    // Add Index Column
                    ->addIndexColumn()

                   
                    //  Parsing Date Formate for Created_At Cloumn
                    ->addColumn('created_at', function($user){
                         return Carbon::parse($user->created_at)->format('Y-m-d');
                    })
                    
                    #Addig Action Column
                    ->addColumn('action',function($user){
                        return '
                            <button data-id="'.$user->id.'" class="btn btn-primary btn-sm edit-user">Edit</button>
                            <button data-id="'.$user->id.'"  class="btn btn-danger btn-sm delete-user">Delete</button>
                        ';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('users');   
    }

    public function edit($id){
        $user = User::findOrFail($id);

        return response()->json($user);
    }

    public function update(Request $request){
        try{
            $user = User::findOrFail($request->input('id'));
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone_number = $request->phone_number;

            $user->save();

            return response()->json(['status'=>'success','message'=>'User Updated Successfully!']);
        }
        catch(\Exception $e){
            return response()->json(['status'=>'error','message'=>'Unable to Find User ' . $e->getMessage()]);
        }
    }
    public function destroy($id){
        $user = User::findOrFail($id);
        if($user){
            $user->delete();
            return response()->json(['status'=>'success','message'=>'User deleted successfully!']);
        }
        return response()->json(['status'=>'failed','message'=>'Uable to delete User!']);

    }
}
