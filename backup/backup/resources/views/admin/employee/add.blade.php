@extends('layouts.app')

@section('title', 'Add User')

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
                        <h4 class="mb-sm-0">Add User</h4>
                        <div class="page-title-right">
                            <a href="{{ route('user.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">Back</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="live-preview">
                                <form method="POST"  action="{{ route('user.store') }}" enctype="multipart/form-data" id="myForm">
                                @csrf
                                    <div class="row gy-4">
                                        <div class="col-lg-6 col-md-6">
                                                <span style="color:red;">*</span><label>Name</label>
                                                <input type="text" class="form-control"
                                                placeholder="Enter Name" name="name" id="name"
                                                autocomplete="off" value="{{ old('name') }}" maxlength="50" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <span style="color:red;">*</span><label>Email</label>
                                            <input type="email" class="form-control"
                                                placeholder="Enter Email" name="email" id="email" autocomplete="off"
                                                value="{{ old('email') }}" maxlength="100" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <span style="color:red;">*</span><label>Mobile</label>
                                            <input type="text" class="form-control"
                                                placeholder="Enter Mobile Number" name="mobile" id="mobile" autocomplete="off" value="{{ old('mobile') }}" onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')"  maxlength="10" minlength="10" required>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <label>Address</label>
                                            <input type="text"  class="form-control" name="address" id="address" maxlength="150" value="{{ old('address') }}">
                                        </div>
                                        <div class="col-lg-6 col-md-4">
                                            <div>
                                                <span style="color:red;">*</span><label>Login Id</label>
                                                <input type="text" class="form-control" name="loginId"   maxlength="20" minlength="6" required>
                                            </div>
                                             @error('loginId')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                         @enderror

                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <span style="color:red;">*</span><label>Password</label>
                                            <input type="password" class="form-control"
                                                placeholder="Enter Password" name="password" id="password" autocomplete="off"   maxlength="6" minlength="6" required>
                                        </div>
                                    <div class="card-footer mt-5" style="float: right;">
                                        <button type="submit" class="btn btn-primary btn-user float-right mb-3 mx-2">Save</button>
                                        <a class="btn btn-primary float-right mr-3 mb-3 mx-2" href="{{ route('user.index') }}">Cancel </a>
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

@section('scripts')
<script>
    function validateFile() 
    {
        var allowedExtension = ['jpeg', 'jpg', 'png', 'webp'];
        var fileExtension = document.getElementById('strPhoto').value.split('.').pop().toLowerCase();
        var isValidFile = false;
        var image = document.getElementById('strPhoto').value;

        for (var index in allowedExtension) {

            if (fileExtension === allowedExtension[index]) {
                isValidFile = true;
                break;
            }
        }
        if (image != "") {
            if (!isValidFile) {
                alert('Allowed Extensions are : *.' + allowedExtension.join(', *.'));
                $('#strPhoto').val("");
            }
            return isValidFile;
        }

        return true;
    }
</script>
@endsection
