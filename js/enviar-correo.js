const url = 'https://systel.pe/correo.php'

async function enviarCorreoContacto() {
    const formulario = document.getElementById('formularioContacto')
    const datos = new FormData(formulario)
    const respuesta = await fetch(url, {
        method: 'POST',
        body: datos
    })
    const resultado = await respuesta.json()

    alert('Correo enviado correctamente')
}


const boton = document.getElementById('boton-enviar')

boton.addEventListener('click', function (evento){
    evento.preventDefault()
    
    enviarCorreoContacto()
})