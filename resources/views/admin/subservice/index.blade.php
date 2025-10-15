@extends('layouts.app')
@section('title', 'Sub Service List')
@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                {{-- Alert Messages --}}
                @include('common.alert')

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card mt-5">

                            <div class="card-body">
                                <div class="row">

                                    <div class="col-lg-5">
                                        <div class="d-flex justify-content-between card-header">
                                            <h5 class="card-title mb-0">Add Sub Service </h5>
                                        </div>

                                        <div class="live-preview">
                                            <form method="POST" action="{{ route('subservice.substore') }}" autocomplete="off"
                                                enctype="multipart/form-data">
                                                @csrf

                                                <div class="modal-body">
                                                    <div class="mt-4 mb-3">
                                                        Service Name <br>
                                                        <input type="hidden" class="form-control" name="serviceId" autocomplete="off"
                                                            value="{{$sname->serviceId }}">
                                                        <input type="text" class="form-control" name="serviceName" autocomplete="off"
                                                            value="{{$sname->serviceName }}" disabled>
                                                       
                                                    </div>
                                                    <div class="mt-4 mb-3">
                                                        <span style="color:red;">*</span>Sub Service Name
                                                        <input type="text" class="form-control" name="sub_serviceName"
                                                            placeholder="Enter Name" maxlength="100" autocomplete="off"
                                                            autofocus required>
                                                    @if($errors->has('sub_serviceName'))
                                                    <span class="text-danger">
                                                        {{ $errors->first('sub_serviceName') }}
                                                    </span>
                                                    @endif

                                                    </div>
                                                    <div class="mt-4 mb-3">
                                                        <span style="color:red;">*</span>Sub Service Photo
                                                        <input type="file" class="form-control" name="Image" required>
                                                    </div>
                                                    <div class="mt-4 mb-3">
                                                        <span style="color:red;"></span>Sub Service Description
                                                        <textarea  class="form-control ckeditor" id="editor1" name="sub_serviceDescription"></textarea>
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
                                            <h5 class="card-title mb-0">Sub Service List</h5>
                                              <!-- <form method="post" action="{{ route('subservice.index') }}" id="myForm">
                                                    @csrf
                                                        <div class="mt-4 mb-3">
                                                                Search By Service Name
                                                                <input type="text" name="search" id="search" class="form-control" value="{{ old('search', isset($search) ? $search : '') }}">
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <input class="btn btn-primary mx-2" type="submit" value="{{'Search'}}">
                                                            <input class="btn btn-primary" type="submit" onclick="myFunction()" value="{{'Reset'}}">
                                                        </div>
                                                </form> -->
                                        </div>
                                        <table id="scroll-horizontal" class="table nowrap align-middle" style="width:100%">
                                            <thead>
                                                <tr class="text-center">
                                                    <th width="1%">No</th>
                                                    <th width="2%">Service Name</th>
                                                    <th width="2%">Sub Service Name</th>
                                                    <th width="2%"> Photo</th>
                                                    <th width="1%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; ?>
                                                @foreach ($service as $servicedata)
                                                    <tr class="text-center">
                                                        <td>{{ $i + $service->perPage() * ($service->currentPage() - 1) }}
                                                        </td>
                                                        <td>{{ $servicedata->serviceName }}</td>
                                                        <td>{{ $servicedata->sub_serviceName }}</td>
                                                        <td> @if($servicedata->photo == '')
                                                            <img src="{{ asset('assets/images/noImage.png')}}" width="50px" height="50px">
                                                        @else
                                                            <img src="{{ asset('/Service/subService/').'/'.$servicedata->photo}}" width="50px" height="50px" >
                                                        @endif</td>


                                                        <td>
                                                            <div class="gap-2">
                                                                <a class="mx-1"  href="#" data-bs-toggle="modal" data-bs-target="#viewModal_{{$servicedata->subserviceId}}" title="View">
                                                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                                                </a>
                                                                <a class="mx-1" title="Edit" href="#"
                                                                    onclick="getEditData(<?= $servicedata->subserviceId ?>)"
                                                                    data-bs-toggle="modal" data-bs-target="#showModal">
                                                                    <i class="far fa-edit"></i>
                                                                </a>

                                                                <a class="" href="#" data-bs-toggle="modal"
                                                                    title="Delete" data-bs-target="#deleteRecordModal"
                                                                    onclick="deleteData(<?= $servicedata->subserviceId ?>);">
                                                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                                                </a>

                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php $i++; ?>

                                    <div class="modal fade flip" id="viewModal_{{$servicedata->subserviceId}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-light p-3">
                                                    <h5 class="modal-title" id="exampleModalLabel">{{ $servicedata->sub_serviceName }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                                        id="close-modal"></button>
                                                </div>

                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <p >{!!  $servicedata->sub_serviceDescription !!}</p>
                                                            
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-center mt-3">
                                            {{ $service->links() }}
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
                <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-light p-3">
                                <h5 class="modal-title" id="exampleModalLabel">Edit Service</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    id="close-modal"></button>
                            </div>
                            <form method="POST" action="{{ route('subservice.update') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="subserviceId" id="subserviceId" value="">
                                <input type="hidden" name="serviceId" id="serviceId" value="">

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Service Name
                                        <input type="text" class="form-control" name="serviceName" id="EditsubstrName"
                                            placeholder="Enter Name" maxlength="50" autocomplete="off" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <span style="color:red;">*</span>Sub Service Name
                                        <input type="text" class="form-control" name="edit_sub_serviceName" id="EditstrName"
                                            placeholder="Enter Name" maxlength="50" autocomplete="off" >
                                    </div>
                                    @if($errors->has('edit_sub_serviceName'))
                                                    <span class="text-danger">
                                                        {{ $errors->first('edit_sub_serviceName') }}
                                                    </span>
                                                    @endif

                                    <div class="mb-3">
                                        <span style="color:red;"></span>Sub Service Photo
                                        <input type="file" id="editImage" name="Image" class="form-control"  accept="image/*">
                                        <input type="hidden" name="hiddenImage" id="hiddenImage"  class="form-control">
                                        <p id="error" style="color:red"></p>
                                        <img src="" width="50px" height="50px" id="editphoto">
                                        
                                        <div id="error"></div>
                                    </div>
                                    <div class="mb-3">
                                        <span style="color:red;"></span>Sub Service Description
                                        <textarea  class="form-control" name="sub_serviceDescription" id="editserviceDescription"></textarea>
                                        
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
                                    <form id="user-delete-form" method="POST" action="{{ route('subservice.destroy') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="subserviceId" id="deleteid" value="">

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
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
        <script>
            // Replace the <textarea id="editor1"> with a CKEditor
            // instance, using default configuration.
            CKEDITOR.replace( 'editor1' );
            CKEDITOR.replace( 'editserviceDescription' );


        function getEditData(id) {
            var url = "{{ route('subservice.edit', ':id') }}";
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
                        console.log(obj.sub_serviceDescription);
                        if(obj.photo == null)
                        {
                            var imageUrl="https://platinumhrsolutions.in/assets/images/noImage.png";
                        }else{

                            var imageUrl="https://platinumhrsolutions.in/Service/subService/"+obj.photo;
                        }
                        if (CKEDITOR.instances.editserviceDescription) {
                            CKEDITOR.instances.editserviceDescription.setData(obj.sub_serviceDescription);
                        }

                        $("#EditsubstrName").val(obj.serviceName);
                        $("#EditstrName").val(obj.sub_serviceName);
                        $('#subserviceId ').val(id);
                        $('#serviceId ').val(obj.serviceId);
                        $('#editserviceDescription ').val(obj.sub_serviceDescription);
                        $("#hiddenImage").val(obj.photo);
                        $('#editphoto').attr('src', imageUrl);

                    }
                });
            }
        }
    </script>

    <script>
        function deleteData(id) {
            $("#deleteid").val(id);
        }
    </script>

@endsection
