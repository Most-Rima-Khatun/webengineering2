@extends('layout')

@section('page-content')
    <legend>Create Employee</legend>
    <form method="post" action="{{ route('employees.store') }}">
        @csrf
        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Enter name">
            <div>{{ $errors->first('name') }}</div>
         </div>

         <div class="form-group">
            <label>Joining_date</label>
            <input type="text" class="form-control" name="joining_date" value="{{ old('joining_date') }}" placeholder="Enter joining_date">
            <div>{{ $errors->first('joining_date') }}</div>
         </div>

         <div class="form-group">
            <label>Designation</label>
            <input type="text" class="form-control" name="designation" value="{{ old('designation') }}" placeholder="Enter designation">
            <div>{{ $errors->first('designation') }}</div>
         </div>

         <div class="form-group">
            <label>Salary</label>
            <input type="text" class="form-control" name="salary" value="{{ old('salary') }}" placeholder="Enter salary">
            <div>{{ $errors->first('salary') }}</div>
         </div>

         <div class="form-group">
            <label>Email</label>
            <input type="text" class="form-control" name="email" value="{{ old('email') }}" placeholder="Enter email">
            <div>{{ $errors->first('email') }}</div>
         </div>

         <div class="form-group">
            <label>Address</label>
            <input type="text" class="form-control" name="address" value="{{ old('address') }}" placeholder="Enter address">
            <div>{{ $errors->first('address') }}</div>
         </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('employees.index') }}" class="btn btn-danger">Back</a>
            </div>
        </div>
    </form>
    

@endsection



