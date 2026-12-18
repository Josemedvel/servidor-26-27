export function ipLogging(req, res, next){
    console.log(`${req.ip} - ${req.originalUrl}`)
    next()
}