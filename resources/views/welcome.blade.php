<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Form</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        .preview-container {
            position: relative;
            display: inline-block;
            margin-top: 5px;
        }

        .preview-container img {
            max-width: 120px;
            display: block;
        }

        .preview-container .remove-btn {
            position: absolute;
            top: -10px;
            right: -10px;
            background: red;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            cursor: pointer;
            font-weight: bold;
            line-height: 18px;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- Success message --}}
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('form.submit') }}" method="POST">
        @csrf

        <div>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <br>

        {{-- Photo --}}
        <div>
            <label>Photo</label><br>
            <input type="file" name="photo" class="temp-file">

            <div class="preview-container">
                <img data-preview="photo" src="{{ old('photo_path') ? asset(old('photo_path')) : '' }}"
                    style="{{ old('photo_path') ? '' : 'display:none' }}">
                <button type="button" class="remove-btn"
                    style="{{ old('photo_path') ? '' : 'display:none' }}">×</button>
            </div>

            <input type="text" name="photo_path" value="{{ old('photo_path') }}">
        </div>

        <br>

        <div>
            <label>Banner</label><br>
            <input type="file" name="banner" class="temp-file">

            <div class="preview-container">
                <img data-preview="banner" src="{{ old('banner_path') ? asset(old('banner_path')) : '' }}"
                    style="{{ old('banner_path') ? '' : 'display:none' }}">
                <button type="button" class="remove-btn"
                    style="{{ old('banner_path') ? '' : 'display:none' }}">×</button>
            </div>
            <input type="text" name="banner_path" value="{{ old('banner_path') }}">
        </div>

        <br>

        <input type="submit" value="Submit">
    </form>

    <script>
        $(document).ready(function() {

            $('.temp-file').on('change', function() {
                let fileInput = $(this)[0];
                if (!fileInput.files.length) return;

                let formData = new FormData();
                formData.append('file', fileInput.files[0]);

                $.ajax({
                    url: "{{ route('upload.temp') }}",
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        let hiddenInput = $('input[name="' + $(fileInput).attr('name') +
                            '_path"]');
                        if (hiddenInput.length) hiddenInput.val(data.path);

                        let previewImg = $('img[data-preview="' + $(fileInput).attr('name') +
                            '"]');
                        if (previewImg.length) {
                            previewImg.attr('src', '/' + data.path).show();
                            previewImg.siblings('.remove-btn').show();
                        }
                    },
                    error: function(err) {
                        console.error('Temp upload failed', err);
                    }
                });
            });

            // Remove button click
            $('.remove-btn').on('click', function() {
                let container = $(this).closest('.preview-container');
                container.find('img').attr('src', '').hide();
                $(this).hide();

                let previewName = container.find('img').data('preview');
                $('input[name="' + previewName + '_path"]').val('');

                $('input[name="' + previewName + '"]').val('');
            });

        });
    </script>

</body>

</html>
