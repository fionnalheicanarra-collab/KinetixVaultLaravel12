@extends('layouts.app')

@section('title', 'Manage Categories - Kinetix Vault')

@section('content')

    <h1>Category Management</h1>

    <p>Manage your Kinetix Vault product categories here.</p>

    <br>

    <a href="{{ route('categories.create') }}" class="btn">
        + Add New Category
    </a>

    <div class="card">

        <h2>All Categories</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->description ?? 'No description' }}</td>
                        <td>
                            <div class="actions">

                                <a href="{{ route('categories.edit', $category->id) }}" class="btn">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn danger"
                                        onclick="return confirm('Are you sure you want to delete this category?')">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No categories found. Add your first category!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <br>

        {{ $categories->links() }}

    </div>

@endsection
