const fileinput2 = document.getElementById('images2');
const filelabel2 = document.getElementById('Imagelabel2');
                
fileinput2.addEventListener('change', function() {
        const Files2 = fileinput.files;
        if (Files2.length > 0) {
        filelabel2.innerText = Files2[0].name;
    } 
    else {
        filelabel2.innerText = 'Images suplémentaires';
    } 
});