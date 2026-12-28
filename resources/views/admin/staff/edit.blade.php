@php
$branches = DB::table('branches')->get();
@endphp


<form action="{{route('admin.staff.update', $user_id)}}" method="post" enctype="multipart/form-data">
    @php $user_details = DB::table('users')->find($user_id); @endphp
@Csrf
	<div class="fpb-7">
		<label for="name" class="eForm-label">{{get_phrase('Name')}}</label>
		<input type="text" name="name" class="form-control eForm-control" value="{{$user_details->name}}" id="name" required>
	</div>

	<div class="fpb-7">
		<label for="branch_id" class="eForm-label">{{get_phrase('Branch')}}</label>
        <select class="form-select eForm-select select2" id="branch_id" name="branch_id">

        	@php
        		$branch = DB::table('branches')->where('id', $user_details->branch_id)->first();
        	@endphp

        	<option value="">{{get_phrase('Select a branch')}}</option>
        	@foreach($branches as $row)
                <option value="{{$row->id}}" @if($user_details->branch_id == $row->id) selected @endif>{{$row->title}}</option>
        	@endforeach
        </select>
    </div>

	<div class="fpb-7">
		<label for="email" class="eForm-label">{{get_phrase('Email')}}</label>
		<input type="email" name="email" class="form-control eForm-control"  value="{{$user_details->email}}" id="email" required>
	</div>

	<div class="fpb-7">
		<label for="role" class="eForm-label">{{get_phrase('User role')}}</label>
		<select name="role" class="form-select eForm-select" required>
			<option value="staff" @if($user_details->role == 'staff') selected @endif>{{get_phrase('Staff')}}</option>
		</select>
	</div>

	<div class="fpb-7">
		<label for="designation" class="eForm-label">{{get_phrase('Designation')}}</label>
		<input type="text" name="designation"  value="{{$user_details->designation}}" class="form-control eForm-control" id="designation">
	</div>

	<div class="fpb-7">
		<label for="photo" class="eForm-label">{{get_phrase('Photo')}}</label>
		<input type="file" name="photo" class="form-control eForm-control-file" id="photo" accept="image/*">
	</div>

	<button type="submit" class="btn-form mt-2 mb-3">{{get_phrase('Apply')}}</button>
</form>

@include('init')
