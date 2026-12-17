import express from "express"

const app = express()
const port = 5000


app.get("/saludo", (req, res)=>{
    let persona = req.query.nombre ?? 'Sin nombre'
    let resultado = ""
    /*if(persona instanceof Object){
        persona = persona[0]
    }
    */
   if(persona == "Sin nombre"){
    res.send(persona)
   }
    if(persona instanceof Object){
        persona.forEach((el) => {
            resultado += `Hola, ${el}<br>`
        })
    }
    console.log(persona, typeof persona)
    res.send(resultado)
})

app.get("/{*splat}", (req, res) => {
    res.send(req.path)
})




app.get("/numbers", (req, res) => {
    let {num1, num2, num3} = req.query
    console.log(num1, num2, num3)
    if(num2 == ""){
        console.log("Detectada cadena vacía")
    }
    res.sendStatus(200)
})

app.listen(port, ()=>{
    console.log("Escuchando...")
})