<!DOCTYPE html>
<html>

<head>
    <title>Create Task</title>
</head>

<body>

    <h1>Tambah Task</h1>

    <form method="POST" action="/tasks">
        @csrf

        <div>
            <label>Title</label><br>
            <input type="text" name="title" required>
        </div>

        <br>

        <div>
            <label>Description</label><br>
            <textarea name="description"></textarea>
        </div>

        <br>

        <button type="submit">Simpan</button>
    </form>

    <a href="/tasks">Kembali</a>

</body>

</html>
