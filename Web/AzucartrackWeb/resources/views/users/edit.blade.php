@extends('layouts.app')

@section('title', 'Edit User | Azucartrack')

@section('content')
    <section class="page-heading">
        <div>
            <p>User Management</p>
            <h1>Edit User</h1>
        </div>
    </section>

    <form class="admin-form" method="POST" action="{{ route('users.update', $user) }}">
        @method('PUT')
        @include('users._form', ['submitLabel' => 'Save Changes'])
    </form>
@endsection
