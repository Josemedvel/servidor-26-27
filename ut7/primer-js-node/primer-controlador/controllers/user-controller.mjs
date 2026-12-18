import { getUsers } from "../services/user-service.mjs";

export function getUser(req, res) {
    const user = getUsers().find(u => u.id === parseInt(req.params.id));
    if (!user) {
        return res.status(404).send("Usuario no encontrado");
    }
    res.send(user);
}