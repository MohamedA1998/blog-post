<x-layout.app title="Laravel 10 - CRUD Example">
    <table id="example" class="display">
        <thead>
            <tr>
                <th>id</th>
                <th>title</th>
                <th>image</th>
                <th>content</th>
                <th>actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td><img src="{{ $post->imageUrl() }}" alt="Image" width="60"></td>
                    <td>{{ $post->content }}</td>
                    <td>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#staticBackdrop" data-id="{{ $post->id }}">
                            update
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="updateImage">
                        <input type="hidden" value="" name="id">
                        <input type="file" name="image" />
                        <input type="submit" value="upload image" />
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).ready(function() {
                $('#staticBackdrop').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    var id = button.data('id');

                    $(this).find('.modal-body form input[name="id"]').val(id);
                });

                $('#updateImage').on('submit', function(e) {
                    e.preventDefault();
                    var formData = new FormData(this);
                    formData.append('_method', 'PATCH');
                    var id = formData.get('id');
                    var url = "{{ route('post.update', ':post') }}".replace(':post', id);
                    console.log(url);
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#staticBackdrop').modal('hide');
                            var id = $('#updateImage input[name="id"]').val();
                            $('tr').each(function() {
                                if ($(this).find('td:first').text() == id) {
                                    $(this).find('img').attr('src', response.image_url);
                                }
                            });
                            $('#updateImage input[name="image"]').val('');
                        },
                        error: function(xhr) {
                            alert('حدث خطأ أثناء رفع الصورة');
                        }
                    });
                });
            });
        </script>
    @endpush
</x-layout.app>
