@extends('admin.master')

@section('title', 'Admin | Featured Gigs')

@section('body')

    <div class="container-fluid">
        <h2 class="mb-4">Featured Gigs</h2>
        
        <div class="input-group mb-3">
            <input type="text" class="form-control" id="liveSearch" placeholder="Search...">
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white font-weight-bold">
                Gigs
                <div class="float-right">
                    <a href="{{route('admin.campaign.create')}}" class="btn btn-primary btn-sm">Create Gig</a>
                </div>
            </div>
            <div class="card-body">
                {{$campaigns->links()}}
                <table class="table table-striped table-bordered" id="sortableTable">
                    <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Title</th>
                        <th scope="col">Per job cost</th>
                        <th scope="col">User</th>
                        <th scope="col">Publish Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Slot</th>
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
                        <tr class="campaignRow draggable-row" data-id="{{$campaign->id}}" data-slot="{{$campaign->second_slot}}">
                            <th scope="row">{{$loop->iteration}}</th>
                            <td>{{$campaign->campaign_title}}</td>
                            <td>{{$campaign->per_cost}}</td>
                            <td>{{$user}}</td>
                            <td>{{ \Carbon\Carbon::parse($campaign->created_at)->format('Y-m-d') }}</td>
                            <td><a href="{{route('admin.campaign.status',$campaign->id)}}" class="btn btn-{{$campaign->gigstatus ? 'success' : 'danger'}} btn-sm">
                                {{$campaign->gigstatus ? 'Active' : 'Inactive'}}
                            </a>
                            </td>
                            <td class="slot-cell">
                                <div class="slot-controls">
                                    <!-- Current slot display -->
                                    <span class="badge {{ $campaign->second_slot ? 'badge-success' : 'badge-secondary' }} mr-2" 
                                          id="slotBadge-{{ $campaign->id }}">
                                        {{ $campaign->second_slot ? 'Slot ' . $campaign->second_slot : 'No Slot' }}
                                    </span>
                                    
                                    <!-- Remove slot button -->
                                    @if($campaign->second_slot)
                                        <button type="button" 
                                                class="btn btn-danger btn-sm remove-slot-btn" 
                                                data-id="{{ $campaign->id }}">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    @endif
                                </div>
                                
                                <!-- Manual slot input -->
                                <div class="manual-slot-input mt-2">
                                    <form action="{{ route('admin.campaign.setfeature') }}" 
                                          method="POST" 
                                          class="manual-slot-form d-inline">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $campaign->id }}">
                                        <!--<div class="input-group input-group-sm">-->
                                        <!--    <input type="number" -->
                                        <!--           name="second_slot" -->
                                        <!--           class="form-control form-control-sm" -->
                                        <!--           placeholder="Set slot #" -->
                                        <!--           style="width: 80px;">-->
                                        <!--    <div class="input-group-append">-->
                                        <!--        <button type="submit" class="btn btn-primary btn-sm">-->
                                        <!--            Set-->
                                        <!--        </button>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </form>
                                </div>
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
                    <!-- Message will be shown here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Sortable JS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
   {{-- The HTML/Blade part remains the same until the JavaScript --}}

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

        // Initialize Sortable
        var sortable = Sortable.create(document.getElementById('sortableBody'), {
            handle: '.draggable-row',
            animation: 150,
            onEnd: function(evt) {
                // Get all rows in the table
                var rows = document.querySelectorAll('#sortableBody .campaignRow');
                var slotAssignments = {};
                
                // Assign sequential slot numbers based on position
                rows.forEach(function(row, index) {
                    var campaignId = row.getAttribute('data-id');
                    var newSlotNumber = index + 1; // 1-based position
                    slotAssignments[campaignId] = newSlotNumber;
                });
                
                // Show loading
                $('#successModal .modal-body').html('Reassigning slots sequentially...');
                $('#successModal').modal('show');
                
                // Send all slots to update sequentially
                $.ajax({
                    url: '{{ route("admin.campaign.setfeature") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        slotAssignments: slotAssignments,
                        action: 'sequential' // New action for sequential update
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#successModal .modal-body').html(response.message);
                            
                            // Reload page to show updated slots
                            setTimeout(function() {
                                $('#successModal').modal('hide');
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function() {
                        $('#successModal .modal-body').html('Error updating slots. Please try again.');
                    }
                });
            }
        });

        // Handle remove slot button clicks
        $(document).on('click', '.remove-slot-btn', function(e) {
            e.preventDefault();
            
            var campaignId = $(this).data('id');
            
            if (confirm('Are you sure you want to remove this slot?')) {
                // Show loading
                $('#successModal .modal-body').html('Removing slot...');
                $('#successModal').modal('show');
                
                $.ajax({
                    url: '{{ route("admin.campaign.setfeature") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: campaignId,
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
                        $('#successModal .modal-body').html('Error removing slot. Please try again.');
                    }
                });
            }
        });

        // // Handle manual slot form submission
        // $(document).on('submit', '.manual-slot-form', function(e) {
        //     e.preventDefault();
            
        //     var form = $(this);
        //     var formData = form.serialize();
        //     var slotInput = form.find('input[name="second_slot"]');
        //     var slotNumber = parseInt(slotInput.val());
            
        //     if (!slotNumber || slotNumber < 1) {
        //         alert('Slot number must be at least 1');
        //         return;
        //     }
            
        //     // Show loading
        //     $('#successModal .modal-body').html('Setting slot...');
        //     $('#successModal').modal('show');
            
        //     $.ajax({
        //         url: form.attr('action'),
        //         method: 'POST',
        //         data: formData,
        //         success: function(response) {
        //             if (response.success) {
        //                 $('#successModal .modal-body').html(response.message);
                        
        //                 // Clear the input
        //                 slotInput.val('');
                        
        //                 // Reload page
        //                 setTimeout(function() {
        //                     $('#successModal').modal('hide');
        //                     location.reload();
        //                 }, 1000);
        //             }
        //         },
        //         error: function() {
        //             $('#successModal .modal-body').html('Error setting slot. Please try again.');
        //         }
        //     });
        // });

        // // Remove manual slot input if value is 0
        // $('.manual-slot-form input[name="second_slot"]').on('input', function() {
        //     if ($(this).val() == '0') {
        //         $(this).val('');
        //     }
        // });
    });
    </script>

    <style>
        .draggable-row {
            cursor: move;
        }
        
        .sortable-chosen {
            background-color: #f8f9fa !important;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .sortable-ghost {
            opacity: 0.5;
            background-color: #e9ecef !important;
        }
        
        .slot-cell {
            min-width: 150px;
        }
        
        .slot-controls {
            display: inline-block;
            vertical-align: middle;
        }
        
        .manual-slot-input {
            margin-top: 5px;
        }
        
        .has-slot {
            background-color: #f0f9ff !important;
        }
    </style>

    <script>
        // Highlight rows with slots
        $(document).ready(function() {
            $('tr[data-slot]').each(function() {
                var slot = $(this).data('slot');
                if (slot && slot > 0) {
                    $(this).addClass('has-slot');
                }
            });
        });
        
        // Set active menu
        $('#Campaigns li:nth-child(3)').addClass('active');
        $('#Campaigns').addClass('show');
    </script>
@endsection