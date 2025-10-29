<?php

namespace App\Http\Controllers;

use App\Models\Employees;
use Illuminate\Http\Request;

class EmployeesController extends Controller
{
    public function index(){
        $employees = Employees::paginate(10);
        return view('employees.index')->with('employees',$employees);
    }

    public function create(){
        return view('employees.create');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'joining_date'=>'required|date',
            'designation'=>'required',
            'salary'=>'required|numeric',
            'email'=>'required|email|unique:employees,email',
            'address'=>'required',
        ]);

        $employees = new Employees();
        $data = $request->only(['name','joining_date','designation','salary','email','address']);
        $employees->create($data);
        // $employee->name = $request->input('name');
        // $employee->joining_date = $request->input('joining_date');
        // $employee->designation = $request->input('designation');
        // $employee->salary = $request->input('salary');
        // $employee->email = $request->input('email');
        // $employee->address = $request->input('address');
        // $employee->save();

        return redirect()->route('employees.index')->with('success','Employee created successfully.');
    }

    public function edit($id){
        $employees = Employees::findOrFail($id);
        return view('employees.edit')->with('employees',$employees);
    }   

    public function update(Request $request, $id){
        $request->validate([
            'name'=>'required',
            'joining_date'=>'required|date',
            'designation'=>'required',
            'salary'=>'required|numeric',
            'email'=>'required|email|unique:employees,email,'.$id,
            'address'=>'required',
        ]);

        $employees =  Employees::find($id);
        $data = $request->only(['name','joining_date','designation','salary','email','address']);
        $employees->update($data);

        // $employee = Employees::findOrFail($id);
        // $employee->name = $request->input('name');
        // $employee->joining_date = $request->input('joining_date');
        // $employee->designation = $request->input('designation');
        // $employee->salary = $request->input('salary');
        // $employee->email = $request->input('email');
        // $employee->address = $request->input('address');
        // $employee->save();

        return redirect()->route('employees.index')->with('success','Employee updated successfully.');
    }

    public function destroy($id){
        $employee = Employees::findOrFail($id);
        $employee->delete();
        return redirect()->route('employees.index')->with('success','Employee deleted successfully.');
    }
}
