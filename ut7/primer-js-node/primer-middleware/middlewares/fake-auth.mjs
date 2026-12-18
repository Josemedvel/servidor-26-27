export function fakeAuth(req, res, next){
    const {name, password} = req.body
    //console.log(name, password)
    if(name != "Jose" || password != "1234"){
        res.status(403).end("Error")
    }else{
        next()
    }
}