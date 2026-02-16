@extends('admin.master')

@section('title', 'Admin | Priority Gigs')

@section('body')

    <div class="container-fluid">
        <h2 class="mb-4">Priority Gigs</h2>
        
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> Click "Set Priority" to make gig priority 1. Click "Remove Priority" to reset.
                </div>
            </div>
        </div>

        <div class="input-group mb-3">
            <input type="text" class="form-control" id="liveSearch" placeholder="Search...">
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white font-weight-bold">
                Gigs
            </div>
            <div class="card-body">
                {{$campaigns->links()}}
                <table class="table table-striped table-bordered">
                    <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Title</th>
                        <th scope="col">Per job cost</th>
                        <th scope="col">User</th>
                        <th scope="col">Publish Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Action</th>
                        <th scope="col" style="width:100px">Timing</th>
                        <th scope="col">Show</th>
                    </tr>
                    </thead>
                    <tbody id="sortableBody">

                    @foreach($campaigns as $campaign)
                    <?php
                        if($campaign->user_id=="Admin"){
                            $user = "Admin";
                        }
                        else{
                            $user = DB::table('employers')->find($campaign->user_id);
                            $user = $user->name;
                        }
                    ?>
                        <tr class="campaignRow" data-id="{{$campaign->id}}" data-priority="{{$campaign->priority}}">
                            <th scope="row">{{$loop->iteration}}</th>
                            <td>{{$campaign->campaign_title}}</td>
                            <td>{{$campaign->per_cost}}</td>
                            <td>{{$user}}</td>
                            <td>{{ \Carbon\Carbon::parse($campaign->created_at)->format('Y-m-d') }}</td>
                            <td><a href="{{route('admin.campaign.status',$campaign->id)}}" class="btn btn-{{$campaign->gigstatus ? 'success' : 'danger'}} btn-sm">
                                {{$campaign->gigstatus ? 'Active' : 'Inactive'}}
                            </a>
                            </td>
                            <td>
                                @if($campaign->priority == 1)
                                    <span class="badge badge-success p-2 mb-2 d-block">Priority 1</span>
                                    <button class="btn btn-sm btn-danger remove-priority-btn w-100" data-id="{{$campaign->id}}">
                                        Remove Priority
                                    </button>
                                @else
                                    <span class="badge badge-secondary p-2 mb-2 d-block">Normal</span>
                                    <button class="btn btn-sm btn-success set-priority-btn w-100" data-id="{{$campaign->id}}">
                                        Set Priority
                                    </button>
                                @endif
                            </td>
                            <td>
                                @if($campaign->mobile==0)
                                <form action="{{route('admin.campaign.make-mobile')}}" method="post">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$campaign->id}}">
                                    <button type="submit" class="btn btn-success btn-sm">Make mobile specific</button>
                                </form>
                                @else
                                <form action="{{route('admin.campaign.undo-mobile')}}" method="post">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$campaign->id}}">
                                    <button type="submit" class="btn btn-danger btn-sm">Undo mobile specific</button>
                                </form>
                                @endif
                            </td>
                            <td>{{ $campaign->timing ?? 'N/A' }}</td>
                            <td>
                                <a href="{{route('admin.campaign.gig-details',$campaign->id)}}" class="btn btn-info btn-sm customs-btn-bd text-white" style="float:left;margin:5px 5px"> <i class="fa fa-eye"></i></a>
                                <a href="{{route('admin.campaign.edit',$campaign->id)}}" class="btn btn-primary btn-sm customs-btn-bd text-white" style="float:left;margin:0px 5px"> <i class="fa fa-edit"></i></a>
                                
                                <form action="{{route("admin.campaign.delete")}}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$campaign->id}}"/>
                                    <button onClick ="return confirm('Are You sure want to delete the gigs ?')" type="submit" class="btn btn-sm btn-danger" style="float:left;margin:0px 5px"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
                {{$campaigns->links()}}
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Success</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Priority updated successfully!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    $(document).ready(function () {
        // Live Search
        $('#liveSearch').on('keyup', function () {
            var searchText = $(this).val().toLowerCase();
            $('.campaignRow').hide();
            $('.campaignRow').filter(function () {
                return $(this).text().toLowerCase().includes(searchText);
            }).show();
        });

        // Handle set priority button click
        $(document).on('click', '.set-priority-btn', function(e) {
            e.preventDefault();
            
            var campaignId = $(this).data('id');
            
            if (confirm('Set this gig as Priority 1?')) {
                // Show loading
                $('#successModal .modal-body').html('Setting priority...');
                $('#successModal').modal('show');
                
                $.ajax({
                    url: '{{ route("admin.campaign.set-priority") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: campaignId,
                        priority: 1,
                        action: 'set'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').html(response.message);
                            
                            // Reload page to show updated priority
                            setTimeout(function() {
                                $('#successModal').modal('hide');
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function() {
                        $('#successModal .modal-body').html('Error setting priority. Please try again.');
                    }
                });
            }
        });

        // Handle remove priority button click
        $(document).on('click', '.remove-priority-btn', function(e) {
            e.preventDefault();
            
            var campaignId = $(this).data('id');
            
            if (confirm('Remove priority from this gig?')) {
                // Show loading
                $('#successModal .modal-body').html('Removing priority...');
                $('#successModal').modal('show');
                
                $.ajax({
                    url: '{{ route("admin.campaign.set-priority") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: campaignId,
                        priority: 0,
                        action: 'remove'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').html(response.message);
                            
                            // Reload page
                            setTimeout(function() {
                                $('#successModal').modal('hide');
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function() {
                        $('#successModal .modal-body').html('Error removing priority. Please try again.');
                    }
                });
            }
        });
    });
    </script>

    <style>
        .priority-1-row {
            background-color: #d4edda !important;
        }
        
        .set-priority-btn, .remove-priority-btn {
            font-size: 12px;
        }
    </style>

    <script>
        // Highlight priority 1 rows
        $(document).ready(function() {
            $('tr[data-priority="1"]').addClass('priority-1-row');
        });
        
        // Set active menu
        $('#Campaigns li:nth-child(3)').addClass('active');
        $('#Campaigns').addClass('show');
    </script>
@endsection