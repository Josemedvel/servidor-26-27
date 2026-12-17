import express from 'express'
import path from "path"


const app = express()
const port = 5000
const curr_path = path.resolve(".")


app.get("/saludo", (req, res) => {
    res.send("<h1>Hola<h2>")
})
app.get("/json", (req, res) => {
    res.json({"telefono": 63548963})
})
app.get("/estado", (req, res) => {
    res.sendStatus(200)
})
app.get("/file", (req, res) => {
    console.log(curr_path)
    const archivo = path.join(curr_path, "pagina.html")
    res.sendFile(archivo)
})

app.get("/download", (req, res) => {
    console.log(curr_path)
    const archivo = path.join(curr_path, "pagina.html")
    res.download(archivo)
})

app.get("/videos", (req, res) => {
    res.redirect("www.wikipedia.com")
})

app.listen(port, ()=>{
    console.log("Escuchando...")
})