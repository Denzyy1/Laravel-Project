@php
    use App\Models\Role;
    use App\Models\User;
@endphp
<x-admin-layout title="Settings">
    <x-slot:content>
        @can('update', $user)
<div class="card mt-4">
    <div class="card-header">
        <h5>Change User Role</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('settings.updateRole') }}" method="POST">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user->id }}">
            <div class="form-floating">
                <select name="role" class="form-control" id="role">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" 
                            {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                <label for="role">Select Role</label>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Update Role</button>
        </form>
    </div>
</div>
@endcan

    </x-slot>

</x-admin-layout>
