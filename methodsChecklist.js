// get checklist from local storage
// used for initial display
// find better way in future
var checklist = JSON.parse(localStorage.getItem('checklist')) || [];

function clearChecklist() {
    // write empty array to checklist and refresh page
    localStorage.setItem('checklist', JSON.stringify([]));
    window.location.reload();
}

// add college to checklist
function addToChecklist(collegeName, completedTasks, totalTasks) {
    // update checklist, if none exists, set to empty array
    checklist = JSON.parse(localStorage.getItem('checklist')) || [];
    
    //hardcoding now, Database too hard, I make things look better
    // 😊😊😊😊😊 aka aaron do it pretty please! 😊😊😊😊😊
    
    // check if already added
    if (!isCollegeIncluded(collegeName)) {
        checklist.push({
            name: collegeName,
            completed_tasks: completedTasks,
            total_tasks: totalTasks
        });
    }

    // write to checklist (no need to refresh because checklist is on a separate page)
    localStorage.setItem('checklist', JSON.stringify(checklist));
}

// remove college from checklist
function removeFromChecklist(collegeName) {
    // update checklist, if none exists, set to empty array
    checklist = JSON.parse(localStorage.getItem('checklist')) || [];
    
    // find index of given college, if exists, remove from array
    var index = checklist.findIndex(item => item.name === collegeName);
    if (index !== -1) {
        checklist.splice(index, 1);
        
        // write to checklist
        localStorage.setItem('checklist', JSON.stringify(checklist));
        
        // update the displayed checklist on the page
        displayList();
    }
}


// check if college in list
function isCollegeIncluded(collegeName){
    return checklist.includes(collegeName)
}