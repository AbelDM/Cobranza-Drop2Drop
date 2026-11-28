var buscard = document.getElementById('buscard');

function traer(){
    var dni = document.getElementById('dni').value;
    
    fetch('https://dniruc.apisperu.com/api/v1/dni/'+dni
    +"?api_token=5917beadace093ae620c0f9e1ea176d3b8e2e9b65c0bc1bf1c349a4c6ee0708e")
    .then(res => res.json())
    .then(data => {
        document.getElementById('dni').value = data.data.dni;
        document.getElementById('nombre').value = data.data.nombres;
        document.getElementById('apellido').value = data.data.apellidoPaterno + 
        ' ' + data.data.apellidoMaterno;
    });
}

buscard.addEventListener('click', traer);