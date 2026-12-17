import express from "express"
import { Router } from "express"
import {tareasRouter} from "./tareas-router.mjs"
const app = express()
const port = 5000

const mainRouter = new Router()

mainRouter.get("/character", (req, res)=>{
    res.json({"character": "Rick"})
})

app.use("/api", mainRouter)
mainRouter.use(tareasRouter)

app.listen(port, ()=>{
    console.log("Escuchando...")
})