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
function addToChecklist(collegeName) {
    // update checklist, if none exists, set to empty array
    checklist = JSON.parse(localStorage.getItem('checklist')) || [];
    
    // check if already added
    if (!isCollegeIncluded(collegeName)) {
        checklist.push(collegeName);
    }
    
    // write to checklist (no need to refresh because checklist is on separate page)
    localStorage.setItem('checklist', JSON.stringify(checklist));
}

// remove college from checklist
function removeFromChecklist(collegeName) {
    // update checklist, if none exists, set to empty array
    checklist = JSON.parse(localStorage.getItem('checklist')) || [];
    
    // find index of given college, if exists remove from array

    var index = checklist.indexOf(collegeName);
    if (index !== -1) {
        checklist.splice(index, 1);
    }
    
    // write to checklist and refresh page
    localStorage.setItem('checklist', JSON.stringify(checklist));
    window.location.reload();
}

// check if college in list
function isCollegeIncluded(collegeName){
    return checklist.includes(collegeName)
}