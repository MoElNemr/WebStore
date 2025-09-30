document.querySelectorAll('form[data-ajax="true"]').forEach(form => {
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        const form = event.target;
        const formData = new FormData(form);
        const actionUrl = form.action;
        const method = form.method.toUpperCase();

        fetch(actionUrl, {
            method: method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire(
                    'Success',
                    data.message,
                    'success'
                ).then(() => {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        window.location.reload();
                    }
                });
            } else {
                Swal.fire(
                    'Error',
                    data.message || 'An error occurred.',
                    'error'
                );
            }
        })
        .catch(error => {
                console.error('Error:', error);
                Swal.fire(
                    'Error',
                    'An unexpected error occurred.',
                    'error'
                );
            }
        );
    });
});

// delete item with confirmation
document.querySelectorAll('[delete-url]').forEach(button => {
    button.addEventListener('click', function(event) {
        event.preventDefault();
        const url = button.getAttribute('delete-url');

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
                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire(
                            'Deleted!',
                            data.message,
                            'success'
                        ).then(() => {
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            } else {
                                window.location.reload();
                            }
                        });
                    } else {
                        Swal.fire(
                            'Error',
                            data.message || 'An error occurred.',
                            'error'
                        );
                    }
                })
                .catch(error => {
                        console.error('Error:', error);
                        Swal.fire(
                            'Error',
                            'An unexpected error occurred.',
                            'error'
                        );
                    }
                );
            }
        });
    });
});

// DataTable initializer function
function initDataTable(selector) {
    if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
        console.error('jQuery or DataTables is not loaded.');
        return;
    }
    $(selector).DataTable({
        "responsive": true,
        "pageLength": 10,
        "lengthMenu": [ [10, 25, 50, 100], [10, 25, 50, 100] ],
        "lengthChange": true,
        "ordering": true,
        "info": true, // Set this to true to enable the info display
        "autoWidth": false,
        "language": {
            "search": "Search:",
            "lengthMenu": "Show _MENU_ entries per page",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries", // Add this line
            "paginate": {
                "next": "Next &raquo;",
                "previous": "&laquo; Previous"
            }
        }
    });
}



