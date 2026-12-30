<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Furniture</title>
    <style>
        body { font-family: sans-serif; background: #f3f5f4; margin: 0; padding: 30px; }
        .box { max-width: 360px; margin: auto; background: #fff; padding: 24px; border-radius: 8px; }
        input, button { box-sizing: border-box; width: 100%; padding: 10px; margin: 6px 0; }
        button { background: #1f4d41; color: #fff; border: 0; cursor: pointer; border-radius: 6px; }
        .success {
            padding: 10px 12px;
            border-radius: 8px;
            background: #e3ede7;
            color: #1f4d41;
            border: 1px solid #b7d0c2;
            font-size: 14px;
            font-weight: 600;
            margin: 8px 0 12px;
        }
        .error {
            padding: 10px 12px;
            border-radius: 8px;
            background: rgba(184, 74, 57, 0.12);
            color: #b84a39;
            border: 1px solid rgba(184, 74, 57, 0.28);
            font-size: 14px;
            font-weight: 600;
            margin: 8px 0 12px;
        }
    </style>
</head>
<body>
    @if($errors->any())
        <p class="error" style="max-width:360px;margin:0 auto 12px;text-align:center">{{ $errors->first() }}</p>
    @endif
    @yield('content')
</body>
</html>


