import express from 'express'

const app = express()
const port = 5000

app.get("/calc/plus/:num1/:num2", (req, res) => {
    console.table(req.params)
    /*
    let num1= parseFloat(req.params.num1)
    let num2= parseFloat(req.params.num2)
    */
    let {num1, num2} = req.params
    num1 = parseFloat(num1)
    num2 = parseFloat(num2)
    if(isNaN(num1) || isNaN(num2)){
        res.send("Math error")
    }
    res.send(num1+num2)
})

app.get("/saludo/:nombre", (req, res) => {
    const recipient = req.params.nombre
    if(recipient){
        res.send(`Hola ${recipient}`)
    }else{
        res.send("No hay a quien saludar")
    }
})

app.get("/saludo", (req, res) => {
    res.send("hola")
})

app.get("/", function (req, res){
    //res.send("Hola Mundo")
    res.sendStatus(200)
})

app.listen(port, ()=>{
    console.log(`Servidor escuchando en el puerto: ${port}`)
})