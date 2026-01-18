<?php

namespace App\Http\Controllers;

use App\Models\employe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use PhpParser\Node\Expr\FuncCall;

class EmployeController extends Controller
{
    public function create()
    {
        return response()->json(['message' => 'User creation endpoint'], 200);
    }

    //store method
    public function store( Request $request){

        // $validated = $request->validate([
        //     'title' => 'required|unique:posts|max:255',
        //     'body' => 'required',
        // ]);

        $emp=new employe;
        $emp->name= $request->name;
        $emp->email= $request->email;
        $emp->hired_date= $request->hired_date;
        $emp->phone= $request->phone;
        $emp->position= $request->position;
        $emp->salary= $request->salary;
        $emp->save();

        return Redirect::back()->with('success', 'Employee added successfully!');

       // return redirect()->route('home')->with('success', 'Employee added successfully!');

        // return "hiring date, ". $request->name. " is ". $request->hired_date;
    }

    //update method
    public function update(Request $request, $id){
        $emp= employe::find($id);
        $emp->name= $request->name;
        $emp->email= $request->email;
        $emp->hired_date= $request->hired_date;
        $emp->phone= $request->phone;
        $emp->position= $request->position;
        $emp->salary= $request->salary;
        $emp->save();

        return Redirect()->route('home')->with('success', 'Employee updated successfully!');
    }

    //update form method
 public function update_form(Request $request, $id){
        $emp= employe::find($id);
        return view('update_form', ['emp'=>$emp]);
    }


    //function to delete employee

    function delete(Request $request, $id){
         //$emp= employe::findOrFail($id);
        $emp= employe::find($id);
        $emp->delete();

        return Redirect()->route('home')->with('success', 'Employee deleted successfully!');
    }

}


