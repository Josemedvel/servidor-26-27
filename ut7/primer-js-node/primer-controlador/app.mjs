import express from "express"
import { getUser } from "./controllers/user-controller.mjs"


const port = 5000
const app = express()

app.get("/usuario/:id", getUser)


app.listen(port, () => {
    console.log(`Servidor escuchando en http://localhost:${port}`)
})