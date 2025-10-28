<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            background: rgba(30, 30, 46, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .card-title {
            color: #ffd700;
            font-weight: 700;
            font-size: 2rem;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }

        .form-label {
            color: #e0e0e0;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #ffd700;
            color: #ffffff;
            box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-control::-webkit-file-upload-button {
            background: #ffd700;
            color: #000;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-control::-webkit-file-upload-button:hover {
            background: #ffed4e;
            transform: translateY(-2px);
        }

        .current-image {
            position: relative;
            display: inline-block;
            border: 2px solid rgba(255, 215, 0, 0.3);
            border-radius: 12px;
            overflow: hidden;
            padding: 8px;
            background: rgba(255, 255, 255, 0.05);
        }

        .current-image img {
            border-radius: 8px;
            display: block;
        }

        .image-label {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(255, 215, 0, 0.9);
            color: #000;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-update {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border: none;
            color: #000;
            padding: 0.75rem 2rem;
            font-weight: 700;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.5);
            color: #000;
        }

        .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border-radius: 12px;
            margin-right: 15px;
        }

        .icon-wrapper i {
            color: #000;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">
        <div class="card shadow-lg rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-wrapper">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h2 class="card-title mb-0">Update Blog</h2>
                </div>

                <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading me-2"></i>Blog Title
                        </label>
                        <input type="text" id="title" name="title" value="{{ $blog->title }}" 
                               class="form-control" placeholder="Enter your blog title..." required>
                    </div>

                    <div class="mb-4">
                        <label for="content" class="form-label">
                            <i class="fas fa-align-left me-2"></i>Content
                        </label>
                        <textarea id="content" name="content" rows="6" class="form-control" 
                                  placeholder="Write your blog content here..." required>{{ $blog->content }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">
                            <i class="fas fa-image me-2"></i>Featured Image
                        </label>
                        
                        @if($blog->image)
                            <div class="mb-3">
                                <div class="current-image">
                                    <span class="image-label">
                                        <i class="fas fa-check-circle me-1"></i>Current
                                    </span>
                                    <img src="{{ $blog->image_url }}" alt="Blog Image" width="250">
                                </div>
                            </div>
                        @endif
                        
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-info-circle me-1"></i>Upload a new image to replace the current one
                        </small>
                    </div>

                    <div class="d-flex justify-content-between gap-3 mt-5">
                        <a href="{{ route('blogs.index') }}" class="btn btn-back">
                            <i class="fas fa-arrow-left me-2"></i>Back to List
                        </a>
                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-save me-2"></i>Update Blog
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
