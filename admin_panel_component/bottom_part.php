        </div>

    </div>
    <script src="js/sweet_alert.js"></script>
    <script>
        document.getElementById("logoutButton").addEventListener("click", function(event) {
            event.preventDefault(); // Stop the form from submitting immediately

            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of the admin panel.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("logoutForm").submit(); // Submit form only if confirmed
                }
            });
        });
    </script>

</body>
</html>