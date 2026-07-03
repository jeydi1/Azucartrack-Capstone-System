@extends('layouts.app')

@section('title', 'User Management | Azucartrack')

@section('content')
    <section class="page-title">
        <h1>User Management</h1>
    </section>

    <section class="stat-grid" aria-label="User statistics">
        <article class="stat-card">
            <span>Total Users</span>
            <strong>{{ $totalUsers }}</strong>
        </article>
        <article class="stat-card">
            <span>Active Accounts</span>
            <strong>{{ $activeUsers }}</strong>
        </article>
        <article class="stat-card">
            <span>Administrators</span>
            <strong>{{ $adminUsers }}</strong>
        </article>
    </section>

    @if (session('status'))
        <div class="notice success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="notice danger">{{ $errors->first() }}</div>
    @endif

    <section class="panel">
        <div class="panel-heading">
            <div>
                <p>Accounts</p>
                <h2>System Users</h2>
            </div>
            <a class="primary-button" href="{{ route('users.create') }}">Add User</a>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th class="actions-column">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->full_name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->role }}</td>
                        <td>{{ $user->contact_number ?: 'Not set' }}</td>
                        <td>
                            <span @class(['status-pill', 'active' => $user->is_active, 'inactive' => ! $user->is_active])>
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a class="secondary-button" href="{{ route('users.edit', $user) }}">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="danger-button" type="submit" @disabled($user->is(auth()->user()))>Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty-state" colspan="6">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="pagination-wrap">
        {{ $users->links() }}
    </div>
@endsection
