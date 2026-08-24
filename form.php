<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <div class="col-3"></div>

        <div class="col-6">
            <form class="p-4 border shadow"
                  action="add-book.php"
                  method="POST">

                <h3 class="text-center mb-4">📚 Add New Book</h3>

                <!-- Book Name -->
                <label class="form-label">Book Name</label>
                <input class="form-control" type="text" name="bookName" required>

                <!-- Author -->
                <label class="form-label mt-3">Author</label>
                <input class="form-control" type="text" name="author" required>

                <!-- Price -->
                <label class="form-label mt-3">Price</label>
                <input class="form-control" type="number" step="0.01" name="price" required>

                <!-- Image URL -->
                <label class="form-label mt-3">Image URL</label>
                <input class="form-control" type="text" name="imageUrl" 
                       placeholder="https://example.com/book.jpg" required>

                <div class="text-center">
                    <button type="submit" class="btn btn-dark mt-4">
                        Insert Book
                    </button>
                </div>

            </form>
        </div>

        <div class="col-3"></div>
    </div>
</div>

</body>
</html>