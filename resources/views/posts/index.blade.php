<x-layout.app title="Laravel 10 - CRUD Example">
    <button class="btn btn-success mb-3" onclick="openModal(null, 'create')">Add New Post</button>

    <table id="table" class="display">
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
                <tr data-id="{{ $post->id }}">
                    <td class="">{{ $post->id }}</td>
                    <td class="col-2 post-title">{{ $post->title }}</td>
                    <td class="col-2"><img src="{{ $post->imageUrl() }}" alt="Image" width="60"></td>
                    <td class="post-content">{{ $post->content }}</td>
                    <td class="col-2">
                        <button type="button" class="btn btn-primary" onclick="openModal({{ $post->id }}, 'show')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-back" viewBox="0 0 16 16">
                                <path
                                    d="M0 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z" />
                            </svg>
                        </button>

                        <button type="button" class="btn btn-primary" onclick="openModal({{ $post->id }}, 'edit')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path
                                    d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                <path fill-rule="evenodd"
                                    d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                            </svg>
                        </button>

                        <button type="button" class="btn btn-danger" onclick="deletePost({{ $post->id }})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                            </svg>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="modal fade" id="postModal" tabindex="-1" aria-labelledby="postModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="postForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="postModalLabel">Show Post</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="postId">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" id="postTitle" name="title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" id="postContent" name="content" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <img id="postImagePreview" class="img-fluid mb-2" style="display:none;">
                            <input class="form-control" type="file" id="postImage" name="image">
                        </div>
                    </div>
                    <div class="modal-footer" id="modalFooter">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveChangesBtn" onclick="submitForm()">Save
                            Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    @push('scripts')
        <script>
            function openModal(id, type) {
                const $modal = $('#postModal');
                const $title = $('#postTitle');
                const $content = $('#postContent');
                const $image = $('#postImage');
                const $preview = $('#postImagePreview');
                const $saveBtn = $('#saveChangesBtn');

                if (type === 'create') {
                    $('#postId').val('');
                    $title.val('').prop('readonly', false);
                    $content.val('').prop('readonly', false);
                    $image.val('').show();
                    $preview.hide();
                    $saveBtn.show();
                    $('#postModalLabel').text('Add New Post');
                } else {
                    const $row = $('tr[data-id="' + id + '"]');
                    $('#postId').val(id);
                    $title.val($row.find('.post-title').text().trim());
                    $content.val($row.find('.post-content').text().trim());
                    $image.val('');
                    $preview.attr('src', $row.find('img').attr('src')).show();

                    const isEdit = type === 'edit';
                    $title.prop('readonly', !isEdit);
                    $content.prop('readonly', !isEdit);
                    $image.toggle(isEdit);
                    $saveBtn.toggle(isEdit);
                    $('#postModalLabel').text(isEdit ? 'Edit Post' : 'Show Post');
                }

                $modal.modal('show');
            }

            const routes = {
                store: "{{ route('post.store') }}",
                update: id => `{{ route('post.update', ':id') }}`.replace(':id', id)
            };

            function submitForm() {
                const id = $('#postId').val();
                const title = $('#postTitle').val();
                const content = $('#postContent').val();
                const image = $('#postImage')[0].files[0];

                const formData = new FormData();
                formData.append('title', title);
                formData.append('content', content);
                if (image) formData.append('image', image);

                const url = id ? routes.update(id) : routes.store;

                const requestService = new CrudService({baseUrl: url});

                if (id) {
                    requestService.update(formData, res => {
                        $('#postModal').modal('hide');
                        showAlert('Successfuly post updated', 'success');
                        setTimeout(() => location.reload(), 2000);
                    }, err => showAlert('we have an error', 'error'))
                } else {
                    requestService.create(formData, res => {
                        $('#postModal').modal('hide');
                        showAlert('Successfuly post created', 'success');
                        setTimeout(() => location.reload(), 2000);
                    }, err => showAlert('we have an error', 'error'))
                }
            }

            function deletePost(id) {
                ConfirmRequest("{{ route('post.destroy', ':id') }}".replace(':id', id), 'DELETE');
            }
        </script>
    @endpush
</x-layout.app>
