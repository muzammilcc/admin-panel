<!-- resources/views/redirecturl.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirect Page</title>
</head>

<body>
    <div>
        <h1>Redirecting....</h1>
        <script>
            const redirectURL = @json($url);
            window.open(redirectURL);
            setTimeout(() => {
                // window.location.href = 'http://localhost:8000/admin/configuration';
                window.location.href = 'https://admin.tallycloud.in/admin/configuration';
            }, 50);
        </script>
    </div>
</body>

</html>
