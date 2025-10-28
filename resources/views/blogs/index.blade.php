<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #ffffff;
        }

        .header-section {
            background: rgba(30, 30, 46, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            margin-bottom: 2rem;
        }

        .page-title {
            color: #00ff87;
            font-weight: 800;
            font-size: 2.5rem;
            text-shadow: 0 0 30px rgba(0, 255, 135, 0.5);
            margin: 0;
        }

        .btn-create {
            background: linear-gradient(135deg, #00ff87 0%, #60efff 100%);
            border: none;
            color: #000;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 135, 0.5);
            color: #000;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border: none;
            color: #fff;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(238, 90, 111, 0.5);
            color: #fff;
        }

        .alert-success {
            background: rgba(0, 255, 135, 0.1);
            border: 1px solid rgba(0, 255, 135, 0.3);
            color: #00ff87;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .card {
            background: rgba(30, 30, 46, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .table-container {
            background: transparent;
            border-radius: 12px;
            overflow: hidden;
        }

        .table {
            color: #ffffff;
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .table thead th {
            border: none;
            padding: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        .table tbody tr {
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border: none;
        }

        .blog-id {
            font-weight: 700;
            color: #00d4ff;
            font-size: 1.1rem;
        }

        .blog-title {
            font-weight: 600;
            color: #00ff87;
        }

        .blog-content {
            color: #d0d0d0;
            line-height: 1.5;
        }

        .blog-image {
            border-radius: 8px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .blog-image:hover {
            transform: scale(1.1);
            border-color: #00ff87;
        }

        .no-image-text {
            color: #888;
            font-style: italic;
        }

        .btn-edit {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border: none;
            color: #000;
            padding: 0.5rem 1rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
            margin-right: 0.5rem;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.5);
            color: #000;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border: none;
            color: #fff;
            padding: 0.5rem 1rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(238, 90, 111, 0.5);
            color: #fff;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #888;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .table {
                font-size: 0.85rem;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">
        <div class="header-section">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-blog fa-2x me-3" style="color: #00ff87;"></i>
                    <h1 class="page-title">My Blog Dashboard</h1>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('blogs.create') }}" class="btn btn-create">
                        <i class="fas fa-plus-circle me-2"></i>Create Blog
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-logout">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success shadow" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="card shadow-lg rounded-4">
            <div class="card-body p-0">
                @if($blogs->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No Blogs Yet</h3>
                        <p>Start by creating your first blog post!</p>
                        <a href="{{ route('blogs.create') }}" class="btn btn-create mt-3">
                            <i class="fas fa-plus-circle me-2"></i>Create Your First Blog
                        </a>
                    </div>
                @else
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 5%;">
                                            <i class="fas fa-hashtag me-1"></i>ID
                                        </th>
                                        <th scope="col" style="width: 20%;">
                                            <i class="fas fa-heading me-1"></i>Title
                                        </th>
                                        <th scope="col" style="width: 35%;">
                                            <i class="fas fa-align-left me-1"></i>Content
                                        </th>
                                        <th scope="col" style="width: 15%;">
                                            <i class="fas fa-image me-1"></i>Image
                                        </th>
                                        <th scope="col" class="text-center" style="width: 25%;">
                                            <i class="fas fa-cog me-1"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($blogs as $blog)
                                        <tr>
                                            <td class="blog-id">#{{ $blog->id }}</td>
                                            <td class="blog-title">{{ $blog->title }}</td>
                                            <td class="blog-content">{{ Str::limit($blog->content, 80) }}</td>
                                            <td>
                                                @if($blog->image)
                                                    <img src="{{ asset('uploads/' . $blog->image) }}" 
                                                         alt="Blog Image" class="blog-image" width="100">
                                                @else
                                                    <span class="no-image-text">
                                                        <i class="fas fa-image-slash me-1"></i>No Image
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-edit btn-sm">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST"
                                                      style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-delete btn-sm"
                                                            onclick="return confirm('Are you sure you want to delete this blog?')">
                                                        <i class="fas fa-trash-alt me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
