async function timeSpent() {
    var time = 0;
    while(1){
        setTimeout(()=>{
            time++;
            console.log(time);
        },1000);
    }
}

