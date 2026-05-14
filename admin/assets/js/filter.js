document.getElementById('filtreMois').addEventListener('keyup', function() {
    let inputValue = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableau tbody tr');
    
    rows.forEach(function(row) {
      let dateCell = row.querySelector('td:nth-child(4)');
      let dateValue = dateCell.textContent || dateCell.innerText;
      
      if (dateValue.toLowerCase().indexOf(inputValue) > -1) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });