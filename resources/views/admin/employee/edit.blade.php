
@extends('layouts.app')

@section('title', 'Edit user')

@section('content')

    <!--<script src="https://cdn.ckeditor.com/4.12.1/standard/ckeditor.js"></script>-->

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                {{-- Alert Messages --}}
                @include('common.alert')

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Edit User</h4>
                            <div class="page-title-right">
                                <a href="{{ route('user.index') }}"
                                    class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                                    Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="live-preview">
                                <form method="POST"  action="{{ route('user.update', $employee->employeeId) }}" enctype="multipart/form-data" id="myForm">
                                @csrf
                                    <div class="row gy-4">
                                        <div class="col-lg-6 col-md-6">
                                                <span style="color:red;">*</span><label>Name</label>
                                                <input type="text" class="form-control"
                                                placeholder="Enter Name" name="name" id="name"
                                                autocomplete="off" value="{{ $employee->name }}" maxlength="50" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <span style="color:red;">*</span><label>Email</label>
                                            <input type="email" class="form-control"
                                                placeholder="Enter Email" name="email" id="email" autocomplete="off"
                                                value="{{ $employee->email }}" maxlength="100" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <span style="color:red;">*</span><label>Mobile</label>
                                            <input type="text" class="form-control"
                                                placeholder="Enter Mobile Number" name="mobile" id="mobile" autocomplete="off" value="{{ $employee->mobile }}" onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')"  maxlength="10" minlength="10" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <label>Address</label>
                                            <input type="text"  class="form-control" name="address" id="address" maxlength="150" value="{{ $employee->address }}">
                                        </div>
                                        <div class="card-footer mt-5" style="float: right;">
                                            <button type="submit"
                                                class="btn btn-primary btn-user float-right mb-3 mx-2">Update</button>
                                            <a class="btn btn-primary float-right mr-3 mb-3 mx-2"
                                                href="{{ route('user.index') }}">Cancel</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
