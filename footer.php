</div>
    
    
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<!-- Bootstrap 4 JS setup -->

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if (isset($_GET['update_success']) && $_GET['update_success'] == 1): ?>
        Swal.fire({
            icon: 'success',
            title: 'Student Updated!',
            text: 'The student information has been updated successfully.',
            showConfirmButton: false,
            timer: 3000
        }).then(() => {
            // Remove the query string from URL after showing the message
            window.history.replaceState(null, null, window.location.pathname);
        });
    <?php endif; ?>
});
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#search").keyup(function(){
        var searchText = $(this).val();
        $.ajax({
            url: "search.php",
            method: "POST",
            data: {search: searchText},
            success: function(data){
                $("#studentTable").html(data);
            }
        });
    });
});
</script>


<script> // Live search functionality
(function(){
  const input = document.getElementById('liveSearch');
  const table = document.getElementById('studentsTable');
  if (!input || !table) return;

  input.addEventListener('keydown', function(e){
    if (e.key === 'Enter') e.preventDefault();
  });

  input.addEventListener('input', function(){
    const q = this.value.trim().toLowerCase();
    const rows = table.querySelectorAll('tbody tr');

    if (!q) {
      rows.forEach(r => r.style.display = '');
      return;
    }

    const keywords = q.split(/\s+/); // hatiin sa bawat space

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      const match = keywords.every(word => text.includes(word)); 
      row.style.display = match ? '' : 'none';
    });
  });
})();
</script>


</body>
</html>