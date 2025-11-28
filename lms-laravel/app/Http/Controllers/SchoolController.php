<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;

class SchoolController extends Controller
{
    public function getAllData()
    {
        $AllSchool = School::all();   
        return response()->json($AllSchool);
    }

    public function AddNewSchool(Request $request)
    {
        $name         = $request->input("name");
        $capacity     = $request->input("capacity");
        $staff        = $request->input("staff");
        $balance      = $request->input("balance");
        $phone_number = $request->input("phone_number");

        $newSchool = new School(); 
        $newSchool->name         = $name;
        $newSchool->capacity     = $capacity;
        $newSchool->staff        = $staff;
        $newSchool->balance      = $balance;
        $newSchool->phone_number = $phone_number;

        $newSchool->save();

        return response()->json($newSchool);
    }
    public function deleteSchool($id){
        $school=School::find($id);
        if(!$school){
            return response()->json(['message'=>'School not found'],404);
        }
        $school->delete();
        return response()->json(['message'=>'School deleted successfully']);

    }
    public function updateSchool(Request $request, $id)
{
    $school = School::findOrFail($id);

    $data = $request->validate([
        'name'         => 'sometimes|string|max:255',
        'capacity'     => 'sometimes|integer|min:0',
        'staff'        => 'sometimes|integer|min:0',
        'balance'      => 'sometimes|numeric',
        'phone_number' => 'sometimes|string|max:30',
    ]);

    $school->update($data);

    return response()->json([
        'message' => 'School updated successfully',
        'data'    => $school
    ],200);
}

}