console.log("hola")

// intervalos y cuentas atrás
/*setTimeout(function (){
    console.log("entre medias")
}, 1000)
function imprimeEntreMedias2(){
    console.log("entre medias 2")
}

setTimeout(imprimeEntreMedias2, 1000)
console.log("adios")

function saluda(){
    console.log("hola")
}

let idInter = setInterval(saluda, 1000)
setTimeout(()=>{clearInterval(idInter)}, 5000)

const { randomInt } = require('crypto')
console.log(randomInt)

let promesa = new Promise((resolve, reject)=>{
    setTimeout(()=>{let numero = randomInt(0, 10)
    if(numero >= 5){
        resolve(numero)
    }else{
        reject("fallo aleatorio")
    }}, 3000)
})

promesa.then(dato => {
    console.log(dato)
}).catch(err =>{
    console.error(err)
})
    
console.log("Adios al programa")


function cuentaAtras(i) {
    console.log(i)
    if(i > 0){
        setTimeout(()=>{cuentaAtras(i-1)}, 1000)
    }else{
        console.log("BOOM")
    }
}

*/

