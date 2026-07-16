function sendMessage(){

    let message = document.getElementById("message").value.trim();

    if(message=="") return;

fetch("/smart-gov-portal/ai/chat.php", {

        method:"POST",

        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },

        body:"message="+encodeURIComponent(message)

    })

    .then(response=>response.text())

    .then(data=>{

        console.log(data);

        let json=JSON.parse(data);

        let box=document.getElementById("messages");

        box.innerHTML+=`
        <div class="user">${message}</div>
        <div class="ai">${json.message}</div>
        `;

        document.getElementById("message").value="";

    })

    .catch(error=>{

        console.log(error);

    });

}