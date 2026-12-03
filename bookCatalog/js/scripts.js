const year_goal_btn = document.querySelector("#goal_btn");
const year_goal = document.querySelector("#year_goal");
const goal_input = document.querySelector("#goal_input");
const search = document.querySelector("#search");


const books = document.querySelectorAll(".book");
const filter = document.querySelector("#filter");

let count = 0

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



search.addEventListener("input", ()=>{
    let clear_search = search.value.toLowerCase().replaceAll(" ", "");
  
    books.forEach(book =>{
        const title = book.querySelector("#book_title");
        let clear_title = title.textContent.toLowerCase().replaceAll(" ", "");
        if(clear_title.includes(clear_search)){
            book.classList.remove("deleted");
        }
        else{
            book.classList.add("deleted");
        }

    })
        
})


filter.addEventListener("change", ()=>{
    let value_of_filter = filter.value;
    books.forEach(book => {
        const genres = book.querySelector("#book_genre");
        genre = genres.textContent
        const matches = value_of_filter === "all" || genre === value_of_filter;
        book.classList.toggle("deleted", !matches);
    });
})