/* ================= NAVBAR SCRIPT ================= */

const toggle = document.getElementById("menuToggle");
const nav = document.getElementById("webNav");

if (toggle && nav) {
    // Create backdrop overlay dynamically if it doesn't exist
    let overlay = document.querySelector(".menu-overlay");
    if (!overlay) {
        overlay = document.createElement("div");
        overlay.className = "menu-overlay";
        document.body.appendChild(overlay);
    }

    toggle.addEventListener("click",function(){
        toggle.classList.toggle("active");
        nav.classList.toggle("active");
        overlay.classList.toggle("active");
        
        // Close all submenus when closing the main menu
        if (!nav.classList.contains("active")) {
            document.querySelectorAll(".web-nav .dropdown").forEach(dropdown => {
                dropdown.classList.remove("open");
            });
        }
    });

    // Close menu when clicking the overlay
    overlay.addEventListener("click", function() {
        toggle.classList.remove("active");
        nav.classList.remove("active");
        overlay.classList.remove("active");
        document.querySelectorAll(".web-nav .dropdown").forEach(dropdown => {
            dropdown.classList.remove("open");
        });
    });
}

// Toggle mobile dropdowns on click
const dropdowns = document.querySelectorAll(".web-nav .dropdown");
dropdowns.forEach(dropdown => {
    const trigger = dropdown.querySelector("a");
    if (trigger) {
        trigger.addEventListener("click", function(e) {
            if (window.innerWidth <= 900) {
                // Prevent navigation on first click so dropdown can open on mobile
                if (!dropdown.classList.contains("open")) {
                    e.preventDefault();
                    
                    // Close other open submenus first (Accordion style)
                    dropdowns.forEach(other => {
                        if (other !== dropdown) {
                            other.classList.remove("open");
                        }
                    });
                    
                    dropdown.classList.add("open");
                }
            }
        });
    }
});

const header = document.getElementById("webHeader");
if (header) {
    const navbarOffset = header.offsetTop;

    window.addEventListener("scroll", function(){
        if(window.pageYOffset > navbarOffset){
            header.classList.add("fixed");
        }else{
            header.classList.remove("fixed");
        }
    });
}

/* ================= END NAVBAR SCRIPT ================= */    


/* ================= SCROLL TO TOP SCRIPT ================= */
window.addEventListener("scroll",function(){
    let btn=document.getElementById("scrollTopBtn");
    if(window.scrollY>300){
        btn.classList.add("active");
    }else{
        btn.classList.remove("active");
    }
});
document.getElementById("scrollTopBtn").onclick=function(){
    window.scrollTo({top:0,behavior:"smooth"});
};
/* ================= END SCROLL TO TOP SCRIPT ================= */

/* ================= ACADEMIC FACULTY SEARCH FILTER ================= */
let facultySearch = document.getElementById('facultySearch');
if (facultySearch) {
    facultySearch.addEventListener('keyup', function(){
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#facultyTable tbody tr");

    rows.forEach(row=>{
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
}
/* ================= ANIMATED ROW REVEAL ================= */
const observer = new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
        if(entry.isIntersecting){
            entry.target.classList.add('show');
        }
    });
},{threshold:0.1});

document.querySelectorAll('#facultyTable tbody tr').forEach(row=>{
    observer.observe(row);
});

/* =================END SCRIPT ACADEMIC FACULTY SEARCH FILTER ================= */

/* =================COURSES PAGE COURSE CURRICULUM SCRIPT ================= */

  (function(){
const accordions=document.querySelectorAll("#psf-bca-wrapper .bca-accordion");
accordions.forEach((acc,i,arr)=>{
acc.addEventListener("click",()=>{
let pair=(i%2===0)?arr[i+1]:arr[i-1];
let active=acc.classList.contains("active");
acc.classList.toggle("active");
if(pair) pair.classList.toggle("active",!active);
});
});
})();

/* =================END COURSES PAGE COURSE CURRICULUM SCRIPT ================= */
// Course Dropdown Tab Switcher
function switchCourseTab(event, tabId) {
    event.preventDefault();
    event.stopPropagation();
    
    let container = event.target.closest('.course-tabs-container');
    if(!container) return;
    
    // Hide all contents
    let contents = container.querySelectorAll('.course-tab-content');
    contents.forEach(c => c.style.display = 'none');
    
    // Remove active class
    let buttons = container.querySelectorAll('.course-tab-btn');
    buttons.forEach(b => b.classList.remove('active'));
    
    // Show target content
    container.querySelector('#' + tabId).style.display = 'flex';
    
    // Add active class
    event.target.classList.add('active');
}
