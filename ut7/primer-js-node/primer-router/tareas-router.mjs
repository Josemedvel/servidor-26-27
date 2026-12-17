import {Router} from "express"

const router = new Router()

router.post("/tarea", (req, res)=>{
    res.send("Tarea creada")
})
router.put("/tarea", (req, res)=>{
    res.send("Tarea modificada")
})
router.delete("/tarea", (req, res)=>{
    res.send("Tarea eliminada")
})
router.get("/tarea", (req, res)=>{
    res.send("Tarea 1")
})

export default router