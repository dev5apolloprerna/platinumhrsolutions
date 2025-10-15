@extends('layouts.app')
@section('title', 'Experience List')
@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                {{-- Alert Messages --}}
                @include('common.alert')

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">

                            <div class="card-body">
                                <div class="row">

                                    <div class="col-lg-5">

                                        <div class="d-flex justify-content-between card-header">
                                            <h5 class="card-title mb-0">Add Experience</h5>
                                        </div>

                                        <div class="live-preview">
                                            <form method="POST" action="{{ route('experience.store') }}" autocomplete="off"
                                                enctype="multipart/form-data">
                                                @csrf

                                                <div class="modal-body">
                                                    <div class="mt-4 mb-3">
                                                        <span style="color:red;">*</span>Experience Name 
                                                            <input type="text" id="experienceName" name="experienceName" class="form-control" value="{{ old('experienceName') }}" maxlength="20" onblur="validatename();" required>
                                                            <p id="nameError" style="color: red;"></p>
                                                            @if($errors->has('experienceName'))
                                                                <span class="text-danger">
                                                                    {{ $errors->first('experienceName') }}
                                                                </span>
                                                            @endif
                                                    </div> 
                                                    <div class="mt-4 mb-3">
                                                        <span style="color:red;">*</span>Sequence
                                                            <input type="text" id="sequence" name="sequence" class="form-control" value="{{ old('sequence') }}" maxlength="3" onblur="validateid();"  required>
                                                         <p id="noError" style="color: red;"></p>

                                                            @if($errors->has('sequence'))
                                                                <span class="text-danger">
                                                                    {{ $errors->first('sequence') }}
                                                                </span>
                                                            @endif
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="hstack gap-2 justify-content-end">
                                                        <button type="submit" class="btn btn-primary mx-2"
                                                            id="add-btn">Submit</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="col-lg-1">
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="d-flex justify-content-between card-header">
                                            <h5 class="card-title mb-0">Experience List</h5>
                                            <div class="modal-body">

                                            
                                            </div>
                                        </div>
                                        <table id="scroll-horizontal" class="table nowrap align-middle" style="width:100%">
                                            <thead>
                                                <tr class="text-center">
                                                    

                                                    <th width="1%">Sr No</th>
                                                    <th width="2%">Name</th>
                                                    <th width="2%">Sequence</th>
                                                    <th width="1%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; ?>
                                                    @foreach($experience as $key => $data)
                                                    <tr class="text-center">
                                                        <td>{{ $i + $experience->perPage() * ($experience->currentPage() - 1) }}
                                                        </td>
                                                        <td>{{ $data->experienceName ?? '' }}</td>
                                                        <td>{{ $data->sequence ?? '' }}</td>
                                                        <td>
                                                            <div class="gap-2">
                                                                <a class="mx-1" title="Edit" href="#"
                                                                    onclick="getEditData(<?= $data->experienceId ?>)"
                                                                    data-bs-toggle="modal" data-bs-target="#showModal">
                                                                    <i class="far fa-edit"></i>
                                                                </a>

                                                                <a class="" href="#" data-bs-toggle="modal"
                                                                    title="Delete" data-bs-target="#deleteRecordModal"
                                                                    onclick="deleteData(<?= $data->experienceId ?>);">
                                                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                                                </a>
                                                                
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php $i++; ?>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-center mt-3">
                                            {{ $experience->links() }}
                                            </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>


                <!--Edit Modal Start-->
                <div class="modal fade flip" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-light p-3">
                                <h5 class="modal-title" id="exampleModalLabel">Edit Experience</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>
                            <form method="POST" action="{{ route('experience.update') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="experienceId" id="experienceId">

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Experience Name
                                         <input type="text" id="editexperienceName" name="editexperienceName" class="form-control" maxlength="20" onblur="validateeditname();" required>
                                         <p id="editnameError" style="color: red;"></p>
                                        @if($errors->has('editexperienceName'))
                                            <span class="text-danger">
                                                {{ $errors->first('editexperienceName') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Sequence
                                         <input type="text" id="editsequence" name="editsequence" class="form-control" maxlength="3" onblur="validateeditid();"  required>
                                                         <p id="editnoError" style="color: red;"></p>
                                        @if($errors->has('editsequence'))
                                            <span class="text-danger">
                                                {{ $errors->first('editsequence') }}
                                            </span>
                                        @endif
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <div class="hstack gap-2 justify-content-end">
                                        <button type="submit" class="btn btn-primary mx-2"
                                            id="add-btn">Update</button>
                                        <button type="button" class="btn btn-primary mx-2"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--Edit Modal End -->

                <!--Delete Modal Start -->
                <div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="btn-close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mt-2 text-center">
                                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                                        colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px">
                                    </lord-icon>
                                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                        <h4>Are you Sure ?</h4>
                                        <p class="text-muted mx-4 mb-0">Are you Sure You want to Remove this Record
                                            ?</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                                    <a class="btn btn-primary mx-2" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('user-delete-form').submit();">
                                        Yes,
                                        Delete It!
                                    </a>
                                    <button type="button" class="btn w-sm btn-primary mx-2"
                                        data-bs-dismiss="modal">Close</button>
                                    <form id="user-delete-form" method="POST" action="{{ route('experience.delete') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="experienceId" id="deleteid" value="">

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Delete modal End -->

            </div>
        </div>
    </div>
@endsection

@section('scripts')

    <script>
        function validatename() 
         {
            var experienceName = $("#experienceName").val();
            var url = "{{ route('experience.validatename') }}";
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    experienceName: experienceName
                },
                success: function(data) {
                    console.log(data);
                    if (data == 1) 
                    {
                        $('#nameError').text('the Experience name has already been taken');
                        $("#experienceName").val("");
                        return false;
                    }

                }
            })
        }
        function validateeditname() {
            var editexperienceName = $("#editexperienceName").val();
            var experienceId = $("#experienceId").val();
            var url = "{{ route('experience.validateeditname') }}";
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    editexperienceName: editexperienceName,experienceId:experienceId
                },
                success: function(data) {
                    console.log(data);
                    if (data == 1) {
                         $('#editnameError').text('the Experience name has already been taken');
                        $("#editexperienceName").val('').focus();
                        return false;
                    }
                }
            })
        }
        function validateid() 
         {
            var sequence = $("#sequence").val();
            var url = "{{ route('experience.validateno') }}";
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    sequence: sequence
                },
                success: function(data) {
                    console.log(data);
                    if (data == 1) 
                    {
                        $('#noError').text('the Sequence no has already been taken');
                        $("#sequence").val("");
                        return false;
                    }

                }
            })
        }
        function validateeditid() {
            var editsequence = $("#editsequence").val();
            var experienceId = $("#experienceId").val();
            var url = "{{ route('experience.validateeditno') }}";
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    editsequence: editsequence,experienceId:experienceId
                },
                success: function(data) {
                    console.log(data);
                    if (data == 1) {
                         $('#editnoError').text('the Sequence no has already been taken');
                        $("#editsequence").val('').focus();
                        return false;
                    }
                }
            })
        }

        function getEditData(id) {
            var url = "{{ route('experience.edit', ':id') }}";
            url = url.replace(":id", id);
            if (id) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    data: {
                        id,
                        id
                    },
                    success: function(data) 
                    {
                        var obj = JSON.parse(data);
                        
                            $("#experienceId").val(obj.experienceId);
                            $("#editexperienceName").val(obj.experienceName);
                            $("#editsequence").val(obj.sequence);
                    }
                });
            }
        }
    </script>

    <script>
        function deleteData(id) {
            $("#deleteid").val(id);
        }
         function myFunction() 
        {
            $('#search').removeAttr('value');
        }
    </script>

@endsection
