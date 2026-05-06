@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ __('Student Management') }}</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                @if (session('status'))
                    <div class="alert alert-success col-12">{{session('status')}}</div>
                @endif

                <div class="col-12">
                    <div class="mb-3">
                        <a href="{{ route('student.add') }}" class="btn btn-info">Add New Student</a>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Student List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Middle Name</th>
                                        <th>Address</th>
                                        <th>Date of Birth</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @if($students->count() > 0)
                                            @foreach($students as $student)
                                                <tr data-id="{{ $student->id }}" data-fname="{{ $student->fname }}" data-lname="{{ $student->lname }}" data-mname="{{ $student->mname }}" data-add="{{ $student->add }}" data-dob="{{ $student->dob }}">
                                                    <td>{{ $student->id }}</td>
                                                    <td>{{ $student->fname }}</td>
                                                    <td>{{ $student->lname }}</td>
                                                    <td>{{ $student->mname }}</td>
                                                    <td>{{ $student->add }}</td>
                                                    <td>{{ $student->dob }}</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary btn-edit">Edit</button>
                                                        <form action="{{ route('student.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center">No students found</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
        <!-- Add page available at route student.add -->
@endsection