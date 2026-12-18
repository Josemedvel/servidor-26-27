import express from "express"
import { Router } from "express"
import { ipLogging } from "./middlewares/ip-logging.mjs"
import { fakeAuth } from "./middlewares/fake-auth.mjs"

const app = express()
const port = 5000
const routerPrivado = new Router()


app.get("/usuarios", (req, res) => {
    res.send("Antonio")
})

// usamos el middleware
app.use(express.json())
app.use(express.urlencoded())
app.use(ipLogging)
routerPrivado.use(fakeAuth)

routerPrivado.post("/usuarios", (req, res) => {
    res.send("Usuario creado")
})
app.delete("/", (req, res)=>{res.send("Hola")})

app.use(routerPrivado)


app.listen(port, ()=>{
    console.log("Escuchando en el 5000")
})