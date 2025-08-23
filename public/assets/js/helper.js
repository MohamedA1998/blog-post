$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

new DataTable('#table');

function showAlert(message, type) {
    Swal.fire({
        title: type == 'success' ? 'Success' : 'Oppps !',
        text: message,
        icon: type,
        confirmButtonText: 'OK',
    });
}

function ConfirmRequest(url, method = "POST", data=[]) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _method: method,
                    ...data
                },
                success: function(response) {
                    showAlert('Sucssfuly Post Is Deleted', 'success')

                    setTimeout(() => location.reload(), 2000);
                },
                error: function(xhr) {
                    showAlert('we have an error', 'error')
                }
            });
        }

        return;
    })
}