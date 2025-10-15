@extends('layouts.app')
@section('title', 'Applied Job List')
@section('content')
<style type="text/css">
.error {
            color: red;
}

    .select2-container {
    min-width: 210px !important;
}

.select2-container--default .select2-search--inline .select2-search__field {
    background: transparent;
    border: none;
    outline: 0;
    box-shadow: none;
    -webkit-appearance: textfield;
    height: 27px important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #00508a !important;
    border: 1px solid #f8f9fa;
    border-radius: 4px;
    cursor: default;
    float: left;
    margin-right: 5px;
    margin-top: 5px;
    padding: 0 5px;
}
</style>

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                {{-- Alert Messages --}}
                @include('common.alert')

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                             <div class="card-header" style="display: flex;justify-content: space-between;">
                                <h5 class="card-title mb-0">Applied Job List</h5>
                               
                                <button title="add member to bucket" type="button" class="btn btn-sm btn-primary" id="addButton">Add to Bucket ({{ $bucketCount ?? 0 }})</button>

                            </div>
                             <div class="card-body">
                              <form method="post" action="{{ route('applied-job.index') }}" id="myForm">
                                <input type="hidden" name="employeeId" id="employeeId" value="{{$userId}}">
                                    @csrf
                                     <div class="row"> 
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="name">Search By Name</label>
                                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', isset($name) ? $name : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Gender</label>
                                            <select class="form-control js-select2" name="gender[]" id="gender" multiple="multiple">
                                                <option value="">Select Gender</option>
                                                    <option value="">Gender</option>
                                                    <option value="Male" {{ in_array('Male', (array) old('gender', $gender ?? [])) ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{ in_array('Female', (array) old('gender', $gender ?? [])) ? 'selected' : '' }}>Female</option>
                                            </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Email</label>
                                            <input type="text" name="email" placeholder="email" id="email" maxlength="50" class="form-control" value="{{ old('email', isset($email) ? $email : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Mobile</label>
                                            <input type="text" name="mobile" placeholder="mobile" id="mobile" maxlength="50" class="form-control" value="{{ old('mobile', isset($mobile) ? $mobile : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Company</label>
                                            <input type="text" name="company" placeholder="company" id="company" maxlength="50" class="form-control" value="{{ old('company', isset($company) ? $company : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Education</label>
                                            <select class="form-control js-select2" name="education[]" id="education" multiple="multiple">
                                                <option value="">Select Education</option>
                                                @foreach($Education as $evalue)
                                                    <option value="{{$evalue->educationId}}" {{ in_array($evalue->educationId, (array) old('education', $education ?? [])) ? 'selected' : '' }}>{{$evalue->educationName}}</option>
                                                @endforeach
                                            </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Experience</label>
                                            <select class="form-control js-select2" name="experience[]" id="experience" multiple="multiple">
                                                <option value="">Select Experience</option>
                                                @foreach($Experience as $evalue)

                                                    <option value="{{$evalue->experienceId}}"  {{ in_array($evalue->experienceId, (array) old('experience', $experience ?? [])) ? 'selected' : '' }}>{{$evalue->experienceName}}</option>
                                                @endforeach
                                            </select>
                                            </div>
                                        </div>
                                         <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Designation</label>
                                            <input type="text" name="designation" placeholder="designation" maxlength="50" class="form-control" value="{{ old('designation', isset($designation) ? $designation : '') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Salary</label>
                                            <select class="form-control js-select2" name="salary[]" id="salary" multiple="multiple">
                                                <option value="">Select Salary</option>
                                                @foreach($SalaryRange as $svalue)
                                                 <option value="{{$svalue->salaryId}}" {{ in_array($svalue->salaryId, (array) old('salary', $salary ?? [])) ? 'selected' : '' }}>{{$svalue->name}}</option>
                                                @endforeach
                                            </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Industry</label>
                                            <select class="form-control js-select2" name="industry[]" id="industry" multiple="multiple">
                                                <option value="">Select Industry</option>
                                                @foreach($Industry as $ivalue)
                                                 <option value="{{$ivalue->industryId}}" {{ in_array($ivalue->industryId, (array) old('industry', $industry ?? [])) ? 'selected' : '' }}>{{$ivalue->IndustryName}}</option>
                                                @endforeach
                                            </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">Function</label>
                                            <select class="form-control js-select2" name="functions[]" id="functions" multiple="multiple">
                                                <option value="">Select Function</option>
                                                @foreach($Functions as $fvalue)
                                                 <option value="{{$fvalue->functionId}}" {{ in_array($fvalue->functionId, (array) old('functions', $functions ?? [])) ? 'selected' : '' }}>{{$fvalue->functionName}}</option>
                                                @endforeach
                                            </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">State</label>
                                            <select class="form-control js-select2" name="state[]" id="state" multiple="multiple">
                                                <option value="">Select State</option>
                                                @foreach($State as $svalue)
                                                 <option value="{{$svalue->stateId}}" {{ in_array($svalue->stateId, (array) old('state', $state ?? [])) ? 'selected' : '' }}>{{$svalue->stateName}}</option>
                                                @endforeach
                                            </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <label for="name">City</label>
                                            <select class="form-control js-select2" name="city[]" id="city" multiple>
                                                <option value="">Select City</option>
                                                @foreach($City as $cvalue)
                                                 <option value="{{$cvalue->cityId}}" {{ in_array($cvalue->cityId, (array) old('city', $city ?? [])) ? 'selected' : '' }}>{{$cvalue->cityName}}</option>
                                                @endforeach
                                            </select>
                                            </div>
                                        </div>

                                        
                                        <div class="col-md-2">
                                            <div class="form-group">
                                            <input class="btn btn-primary" style="margin-top: 15%;" type="submit" value="{{'Search'}}">
                                            <input class="btn btn-primary" style="margin-top: 15%;" type="submit" onclick="myFunction()" value="{{'Reset'}}">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div> 
                        </div>
                       
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                           

                            <div class="card-body">
                                <div class="row">

                                    <div class="col-lg-12">
                                        
                                        <table id="scroll-horizontal" class="table nowrap align-middle" style="width:100%">
                                            <thead>
                                                <tr class="text-center">
                                                    <th width="1%"><input type="checkbox" id="selectAll"></th>
                                                    <th width="1%">No</th>
                                                    <th width="2%">Job Title</th>
                                                    <th width="2%">Industry</th>
                                                    <th width="2%">Function</th>
                                                    <th width="2%">Name</th>
                                                    <!--<th width="2%">Last Name</th>-->
                                                    <!--<th width="2%">Gender</th>
                                                    <th width="2%">DOB</th>-->
                                                    <th width="2%">Email</th>
                                                    <th width="2%">Mobile</th>
                                                    <th width="2%">Experience</th>
                                                    <th width="2%">Salary Range</th>
                                                    <th width="2%">State</th>
                                                    <th width="2%">City</th>

                                                    <th width="2%">Resume</th>
                                                    <th width="1%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; ?>
                                                @foreach ($appliedJob as $data)
                                                    <tr class="text-center">
                                                        <td><input type="checkbox" name="memberId[]" id="memberId" value="{{$data->candidateId}}"></td>
                                                        <td>{{ $i + $appliedJob->perPage() * ($appliedJob->currentPage() - 1) }}
                                                        </td>
                                                        <td>{{ $data->jobTitle }}</td>
                                                        <td>{{ $data->industry }}</td>
                                                        <td>{{ $data->functions }}</td>
                                                        <td>{{ $data->firstName }} {{ $data->lastName }}</td>
                                                        <td>{{ $data->Email }}</td>
                                                        <td>{{ $data->Mobile }}</td>
                                                        <td>{{ $data->experience }}</td>
                                                        <td>{{ $data->current_CTC }}</td>
                                                        <td>{{ $data->state }}</td>
                                                        <td>{{ $data->city }}</td>
                                                        <td>
                                                            <?php
                                                                $jobDate=date('Y/m/d', strtotime($data->created_at))
                                                            ?>
                                                        <a class="mx-2" target="_blank"
                                                            href="{{ asset($jobDate) . '/' . $data->resume }}"
                                                            title="Pdf Details">
                                                            <i
                                                                class="fa-solid fa-file-pdf fa-lg"></i>
                                                        </a>
                                                    </td>
                                                        <td>
                                                            <div class="gap-2">
                                                                 <a class="mx-1"  href="#" data-bs-toggle="modal" data-bs-target="#viewModal_{{$data->candidateId}}" title="View">
                                                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                                                </a>
                                                                <!-- <a class="mx-1" title="Edit" href="{{ route('applied-job.edit', $data->jobId) }}">
                                                                    <i class="far fa-edit"></i>
                                                                </a>

                                                                <a class="" href="#" data-bs-toggle="modal"
                                                                    title="Delete" data-bs-target="#deleteRecordModal"
                                                                    onclick="deleteData(<?= $data->jobId ?>);">
                                                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                                                </a> -->


                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <!------model for view description ------------------->

                                                        <div class="modal fade flip" id="viewModal_{{$data->candidateId}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-light p-3">
                                                                    <h5 class="modal-title" id="exampleModalLabel">{{ $data->jobTitle }} </h5>

                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"id="close-modal"></button>
                                                                </div>

                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <p>Name : {{ $data->firstName }} {{ $data->lastName }}</p>
                                                                            <p>Gender : {{ $data->Gender }}</p>
                                                                            <p>DOB : {{ date('d-m-Y', strtotime($data->DOB)) }}</p>
                                                                            <p>Email : {{ $data->Email }}</p>
                                                                            <p>Mobile : {{ $data->Mobile }}</p>
                                                                            <p>State : {{ $data->state }}</p>
                                                                            <p>City : {{ $data->city }}</p>
                                                                            <p>Company : {{ $data->Company }}</p>
                                                                            <p>Designation : {{ $data->Designation }}</p>
                                                                            <p>Experience : {{ $data->experience }}</p>
                                                                            <p>Current CTC : {{ $data->current_CTC }}</p>
                                                                            <p>Education : {{ $data->education }}</p>
                                                                            <p>Institute : {{ $data->Institute }}</p>
                                                                            <p>Funcation : {{ $data->functions }}</p>
                                                                            <p>Industry : {{ $data->industry }}</p>
                                                                            
                                                                        </div>
                                                                    </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php $i++; ?>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-center mt-3">
                                            {{ $appliedJob->appends(request()->except('page'))->links() }}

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
                                    <form id="user-delete-form" method="POST" action="{{ route('applied-job.destroy') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="jobId" id="deleteid" value="">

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
            function myFunction() 
        {
            $('#name').val('');
            $('#jobTitle').removeAttr('value');
            $('#experience').val([]);
            $('#industry').val([]);
            $('#salary').val([]);
            $('#functions').val([]);
            $('#state').val([]);
            $('#city').val([]);
            $('#gender').val([]);
            $('#education').val([]);
            $('#email').val('');
            $('#mobile').val('');
            $('#company').val('');
            $('#myForm').submit();

        }
         /*function myFunction() 
        {
            $('#myForm')[0].reset(); // Reset the form
            $('#myForm').submit();   // Submit the form

        }*/
        $(document).ready(function() 
        {
             $(".js-select2").select2({
                closeOnSelect : false,
                placeholder : "Placeholder",
                // allowHtml: true,
                allowClear: true,
                tags: true // создает новые опции на лету
            });
        

            // Select/Deselect all checkboxes
            $('#selectAll').click(function() {
                $('input[name="memberId[]"]').prop('checked', this.checked);
            });

            // If all checkboxes are checked, check the 'select all' checkbox
            $('input[name="memberId[]"]').click(function() {
                if ($('input[name="memberId[]"]:checked').length == $('input[name="memberId[]"]').length) {
                    $('#selectAll').prop('checked', true);
                } else {
                    $('#selectAll').prop('checked', false);
                }
            });

            // Handle form submission
            $('#addButton').click(function() 
            {
                var employeeId=$('#employeeId').val();
                var selectedmemberId = $('input[name="memberId[]"]:checked').map(function() 
                {
                    return this.value;
                }).get();

                if (selectedmemberId.length > 0) 
                {
                    $.ajax({
                        url: "{{ route('bucket.addMember') }}",
                        method: 'POST',
                        data: {
                            memberId: selectedmemberId,
                            employeeId: employeeId,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) 
                        {
                            alert(response.success);
                        },
                        error: function(error) {
                            alert('An error occurred.');
                        }
                    });
                } else {
                    alert('Please select at least one item.');
                }
            });
        });

    </script>

@endsection
