let arr = new Array("Juan", "Manoli", "Sandra")
console.log(arr)

for(let i = 0; i < arr.length; i++){
    console.log(arr[i])
}
arr.forEach((elemento, idx) => {console.log(elemento, idx)})

let arr2 = [1,2,3]

console.log(arr2.map((elemento) => {
    return elemento * 2
}))
console.log(arr2.filter((elemento) => {
    return elemento % 2 == 0
}))
console.log(arr2.reduce((elemento, acc) => {
    acc = acc + elemento
    return acc
}))


console.log(arr2[arr2.length-1])