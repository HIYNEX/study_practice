const year_goal_btn = document.querySelector("#goal_btn");
const year_goal = document.querySelector("#year_goal");
const goal_input = document.querySelector("#goal_input");

year_goal_btn.addEventListener("click", ()=>{
    if (year_goal.classList.contains("hidden")){
        goal_input.disabled = false
        year_goal.classList.remove("hidden");
    }
    else{
        year_goal.classList.add("hidden");
        goal_input.disabled = true
    }
})