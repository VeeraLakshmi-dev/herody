@extends('admin.master')

@section('title', 'Team Leads - ' . $teamName)
@section('body')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>
                <i class="fa fa-users"></i> Leads for {{ $teamName }}
                @if(isset($team) && $team)
                    <small class="text-muted">(Slug: {{ $team->team_slug }})</small>
                @endif
            </h2>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Back to Teams
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-0">Total Leads: {{ $leads->total() }}</h5>
                </div>
                <div class="col-md-6 text-right">
                    <form method="GET" action="">
                        <div class="input-group" style="max-width: 300px; margin-left: auto;">
                            <input type="text" name="search" class="form-control" placeholder="Search by name/email..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($leads->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Course Type</th>
                                <th>Destination & Cost</th>
                                <th>Year</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                            <tr>
                                <td>{{ $lead->id }}</td>
                                <td>
                                    <strong>{{ $lead->first_name }} {{ $lead->last_name }}</strong>
                                </td>
                                <td>{{ $lead->email }}</td>
                                <td>{{ $lead->tel_mobile }}</td>
                                <td>{{ $lead->desired_course_type }}</td>
                                <td>
                                    @php
                                        $countryMapping = [
                                            'Australia' => ['flag' => '🇦🇺', 'cost' => '₹20 – 42 L'],
                                            'Ireland' => ['flag' => '🇮🇪', 'cost' => '₹15 – 25 L'],
                                            'New Zealand' => ['flag' => '🇳🇿', 'cost' => '₹18 – 30 L'],
                                            'Dubai' => ['flag' => '🇦🇪', 'cost' => '₹18 – 36 L'],
                                            'UAE' => ['flag' => '🇦🇪', 'cost' => '₹18 – 36 L'],
                                            'United Arab Emirates' => ['flag' => '🇦🇪', 'cost' => '₹18 – 36 L'],
                                            'United Kingdom' => ['flag' => '🇬🇧', 'cost' => '₹25 – 35 L (approx)'],
                                            'UK' => ['flag' => '🇬🇧', 'cost' => '₹25 – 35 L (approx)'],
                                            'United States' => ['flag' => '🇺🇸', 'cost' => '₹30 – 75 L'],
                                            'USA' => ['flag' => '🇺🇸', 'cost' => '₹30 – 75 L'],
                                            'US' => ['flag' => '🇺🇸', 'cost' => '₹30 – 75 L'],
                                            'France' => ['flag' => '🇫🇷', 'cost' => '₹10 – 20 L (generally)'],
                                            'Germany' => ['flag' => '🇩🇪', 'cost' => '₹8 – 15 L (very affordable)'],
                                            'Canada' => ['flag' => '🇨🇦', 'cost' => '₹25 – 40 L'],
                                        ];
                                        
                                        $country = $lead->country_interested;
                                        $display = $country;
                                        $cost = '';
                                        
                                        // Find matching country (case-insensitive)
                                        foreach ($countryMapping as $key => $value) {
                                            if (stripos($country, $key) !== false) {
                                                $display = $value['flag'] . ' ' . $country;
                                                $cost = $value['cost'];
                                                break;
                                            }
                                        }
                                        
                                        // If no direct match, try common variations
                                        if (!$cost) {
                                            $lowerCountry = strtolower($country);
                                            if (strpos($lowerCountry, 'australia') !== false) {
                                                $display = '🇦🇺 ' . $country;
                                                $cost = '₹20 – 42 L';
                                            } elseif (strpos($lowerCountry, 'ireland') !== false) {
                                                $display = '🇮🇪 ' . $country;
                                                $cost = '₹15 – 25 L';
                                            } elseif (strpos($lowerCountry, 'zealand') !== false) {
                                                $display = '🇳🇿 ' . $country;
                                                $cost = '₹18 – 30 L';
                                            } elseif (strpos($lowerCountry, 'dubai') !== false || strpos($lowerCountry, 'uae') !== false || strpos($lowerCountry, 'emirates') !== false) {
                                                $display = '🇦🇪 ' . $country;
                                                $cost = '₹18 – 36 L';
                                            } elseif (strpos($lowerCountry, 'united kingdom') !== false || strpos($lowerCountry, 'uk') !== false || strpos($lowerCountry, 'britain') !== false) {
                                                $display = '🇬🇧 ' . $country;
                                                $cost = '₹25 – 35 L (approx)';
                                            } elseif (strpos($lowerCountry, 'united states') !== false || strpos($lowerCountry, 'usa') !== false || strpos($lowerCountry, 'us') !== false || strpos($lowerCountry, 'america') !== false) {
                                                $display = '🇺🇸 ' . $country;
                                                $cost = '₹30 – 75 L';
                                            } elseif (strpos($lowerCountry, 'france') !== false) {
                                                $display = '🇫🇷 ' . $country;
                                                $cost = '₹10 – 20 L (generally)';
                                            } elseif (strpos($lowerCountry, 'germany') !== false) {
                                                $display = '🇩🇪 ' . $country;
                                                $cost = '₹8 – 15 L (very affordable)';
                                            } elseif (strpos($lowerCountry, 'canada') !== false) {
                                                $display = '🇨🇦 ' . $country;
                                                $cost = '₹25 – 40 L';
                                            }
                                        }
                                    @endphp
                                    
                                    <div>
                                        <strong>{{ $display }}</strong>
                                        @if($cost)
                                            <br>
                                            <small class="text-success">
                                                <i class="fa fa-rupee-sign"></i> {{ $cost }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $lead->departure_year }}</td>
                                <td>{{ $lead->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    {{ $leads->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa fa-users fa-3x text-muted mb-3"></i>
                    <h4>No leads found</h4>
                    <p class="text-muted">No leads have been submitted for this team yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .table td {
        vertical-align: middle;
    }
</style>
@endsection