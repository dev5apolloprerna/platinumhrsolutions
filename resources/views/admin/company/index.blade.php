@extends('layouts.app')
@section('title', 'Banner List')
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
                                            <h5 class="card-title mb-0">Add Company </h5>
                                        </div>

                                        <div class="live-preview">
                                            <form method="POST" action="{{ route('company.store') }}"
                                                autocomplete="off" id="uploadForm"  enctype="multipart/form-data">
                                                @csrf

                                                <div class="modal-body">
                                                    <div class="mb-3 form-group">
                                                        <span style="color:red;">*</span>Photo
                                                        <input type="file" class="form-control" name="strPhoto"
                                                             autocomplete="off"
                                                            required autofocus>
                                                        @error('strPhoto')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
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
                                            <h5 class="card-title mb-0">Company List</h5>
                                        </div>
                                        
                                        <table id="scroll-horizontal" class="table nowrap align-middle mt-3"
                                            style="width:100%">
                                            <thead>
                                                <tr class="text-center">
                                                    <th >No</th>
                                                    <th >Photo</th>
                                                    <th >Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; ?>
                                                @foreach ($datas as $data)
                                                    <tr class="text-center">
                                                        <td>{{ $i + $datas->perPage() * ($datas->currentPage() - 1) }}
                                                        </td>
                                                        <td>
                                                           
                                                            <a href="{{ asset('/Company/').'/'.$data->strPhoto }}"
                                                                target="_blank" class="mx-1">
                                                                <img src="{{ asset('/Company/').'/'.$data->strPhoto }}" alt="" width="50px" height="50px">
                                                            </a>
                                                        </td>
                                                        
                                                        <td>
                                                            <div class="gap-2">
                                                                <a class="mx-1" href="#" data-bs-toggle="modal"
                                                                    title="Delete" data-bs-target="#deleteRecordModal"
                                                                    onclick="deleteData(<?= $data->companyId ?>);">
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
                                            {{ $datas->links() }}
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>


                    </div>
                </div>

                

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
                                    <form id="user-delete-form" method="POST"
                                        action="{{ route('company.destroy') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="companyId" id="deleteid" value="">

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
        function deleteData(id) {
            $("#deleteid").val(id);
        }
    </script>

<!-- Include jQuery Validation Plugin -->
  <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script> 

<script>
    // Custom method to check file size
    $.validator.addMethod('fileSize', function(value, element, param) {
        // Get the file size in bytes
        var fileSize = element.files[0].size;
        // Convert the file size from bytes to KB
        fileSize = fileSize / 1024;
        // Check if file size is less than or equal to param (1 MB)
        return fileSize <= param;
    }, 'File size must be less than or equal to {0} KB');

    // Validate the form
    $(document).ready(function() {
        $('#uploadForm').validate({
            rules: {
                strPhoto: {
                    required: true,
                    fileSize: 1024 // 1 MB in KB
                }
            },
            messages: {
                strPhoto: {
                    required: "Please select an image file",
                    fileSize: "File size must be less than or equal to 1 MB"
                }
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
        $('#uploadVideoForm').submit(function(e) {
            var fileInput = $('#videoFile');
            var maxSize = 20 * 1024 * 1024; // 20MB in bytes

            if (fileInput.get(0).files.length) {
                var fileSize = fileInput.get(0).files[0].size; // in bytes
                if (fileSize > maxSize) {
                    $('#videoError').text('File size must be less than or equal to 20MB.')
                    e.preventDefault(); // prevent form submission
                }
            }
         });
});
</script>

@endsection
