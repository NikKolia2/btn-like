document.querySelectorAll(".like-btn").forEach(function(button){
    button.addEventListener("click", changeLike)
})

function changeLike(e){
    let el = e.target
    let resourceId = el.dataset?.id;
        
        
    if(resourceId){
        triggerApi(resourceId).then((response) => {
            if(response?.error){
                alert(response.error)
            }else{
                elCount = el.querySelector(".like-count");
                if(elCount){
                    elCount.innerHTML = response.count;
                }
            }
        })
    }
}

async function triggerApi(id){
    try{
        let response = await fetch('/connectors/like/?resource_id=' + id); 

        return response.json();
    }catch(th){
        alert("Произошла ошибка.");
        console.log(th);
    }
}