@extends('admin.master')

@section('title', 'Admin | Edit Gig')
@section('heads')
<style>
    .cats{
        background: #ffff;
        color: black;
        box-shadow: 0 0 2px 2px gray;
        border-radius: 5px;
    }
</style>
@endsection

@section('body')
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <h4 class="text-left">Edit Gig</h4>
            <form action="{{route('admin.update.campaign',$gig->id)}}" method="post" enctype="multipart/form-data">
            @csrf
                <div class="form-group mb-3">
                    <label for="campaign_title">Enter gig name</label>
                    <input type="text" class="form-control form-control-lg" name="campaign_title" placeholder="Enter gig name" value="{{$gig->campaign_title}}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="brand">Enter brand name</label>
                    <input type="text" class="form-control form-control-lg" name="brand" placeholder="Enter brand name" value="{{$gig->brand}}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="description">Enter about gig</label>
                    <textarea name="description" required>{{$gig->description}}</textarea>
                </div>
                <div class="form-group mb-3">
                    <label for="banner">Upload Banner</label>
                    <input type="file" name="upload" class="form-control form-control-lg">

                    @if(!empty($gig->banner))
                        <div class="mt-2">
                            <a href="{{ asset($gig->banner) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                View Uploaded Image
                            </a>
                        </div>
                    @endif
                </div>
                <div class="form-group mb-3">
                    <label for="per_cost">Enter amount per user</label>
                    <input type="number" name="per_cost" value="{{$gig->per_cost}}" class="form-control form-control-lg" required>
                </div>
                <div class="form-group mb-3">
                    <label for="expire_date">Expiration Date</label>
                    <input type="date" name="expire_date" class="form-control form-control-lg" 
                           value="{{ $gig->expire_date ? \Carbon\Carbon::parse($gig->expire_date)->format('Y-m-d') : '' }}"
                           min="{{ date('Y-m-d') }}">
                    <small class="text-muted">Leave empty if the gig has no expiration date</small>
                </div>
                <div class="form-group mb-3">
                    <label for="submission_limit">Submission Limit</label>
                    <input type="number" name="submission_limit" class="form-control form-control-lg" 
                           value="{{ $gig->submission_limit }}" min="0" placeholder="0 = Unlimited">
                    <small class="text-muted">Enter 0 for unlimited submissions</small>
                </div>
                <div class="form-group mb-3">
                    <label for="timing">Enter Timing (in minutes)</label>
                    <input type="number" class="form-control form-control-lg" name="timing" 
                           placeholder="Enter Time in minutes" value="{{$gig->timing }}">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description');
</script>
@endsection