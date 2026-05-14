const fileinput = document.getElementById('images');
const filelabel = document.getElementById('Imagelabel');
                
fileinput.addEventListener('change', function() {
        const Files = fileinput.files;
        if (Files.length > 0) {
        filelabel.innerText = Files[0].name;
    } 
    else {
        filelabel.innerText = 'Choisir une image';
    } 
});





