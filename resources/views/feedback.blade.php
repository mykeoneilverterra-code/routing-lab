<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Feedback Page</title>
</head>

<body>

    <h1>Feedback Activity</h1>

    <p>Click the button below to send feedback.</p>

    <form action="/feedback" method="POST">

        @csrf

        <button type="submit">
            Submit Feedback
        </button>

    </form>


    <hr>


    <p>You can also test the DELETE request below.</p>

    <form action="/feedback/1" method="POST">

        @csrf

        @method('DELETE')

        <button type="submit">
            Delete Feedback #1
        </button>

    </form>

</body>
</html>