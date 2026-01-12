 let currentScale = 1;

        function openImageModal(src) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('zoomImage');
            modal.style.display = 'flex';
            img.src = src;
            currentScale = 1;
            img.style.transform = `scale(${currentScale})`;

            img.addEventListener('wheel', zoomImage);
        }

        function closeImageModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.getElementById('zoomImage').removeEventListener('wheel', zoomImage);
        }

        function zoomImage(event) {
            event.preventDefault();
            currentScale += (event.deltaY < 0 ? 0.1 : -0.1);
            currentScale = Math.min(Math.max(currentScale, 0.5), 3); // Limits zoom level
            document.getElementById('zoomImage').style.transform = `scale(${currentScale})`;
        }


        function confirmReset() {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will reset the user's password to default (user).",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, reset it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('resetPasswordForm').submit();
            }
        });
    }


    function printUserInfo() {
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to print this user's information?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Yes, print it'
        }).then((result) => {
            if (result.isConfirmed) {
                const printContents = document.getElementById('print_section').innerHTML;
                const originalContents = document.body.innerHTML;

                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            }
        });
    }
