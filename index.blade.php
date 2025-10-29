@extends('layout')

@section('page-content')
<table class="table table-bootrap">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Joining_date</th>
        <th>Designation</th>
        <th>Salary</th>
        <th>Email</th>
        <th>Address</th>
        <th>Action</th>
    </tr>

    @foreach ($employees as $employee)
    <tr>
        <td>{{ $employee->id }}</td>
        <td>{{ $employee->name }}</td>
        <td>{{ $employee->joining_date }}</td>
        <td>{{ $employee->designation }}</td>
        <td>{{ $employee->salary }}</td>
        <td>{{ $employee->email }}</td>
        <td>{{ $employee->address }}</td>
        <td><a href="{{ route('employees.create') }}">Add New Employee</a></td>
        <td><a href="{{ route('employees.edit',$employee->id) }}">Edit</a></td>
        <td>
            <form method="post" action="{{ route('employees.destroy', parameters: $employee->id) }}" onsubmit="return confirm('Are you sure you want to delete this record?')" style="display: inline;">
                    @csrf
                    @method('DELETE')
                     <input type="hidden" name="id" value="{{ $employee->id }}">
                    <button type="submit" class="btn btn-link text-danger">Delete</button>
        </form>

        </td>
            
            
    </tr>
    
    @endforeach


</table>
{{ $employees->links() }}

@endsection