// not too sure if this is the smartest way of doing this, but im too tired, will fix later

function displayList(){
    //create bulleted list
    var checklistElement = document.createElement('ul');

    checklist.forEach(function(college) {
        // for each college in checklist, create a bullet, and fill
        var listItem = document.createElement('li');
        listItem.textContent = college;

        // add a remove button at the end of each bullet
        var removeButton = document.createElement('button');
        removeButton.textContent = 'Remove';
        removeButton.onclick = function() {
            removeFromChecklist(college);
        };

        // removeButton is child of listItem, listItem is child of checklist
        listItem.appendChild(removeButton);
        checklistElement.appendChild(listItem);
    });

    // checklist is child of body
    document.body.appendChild(checklistElement);

    // Add clear all button to bottom of 
    var clearAllButton = document.createElement('button');
    clearAllButton.textContent = 'Clear All';
    clearAllButton.onclick = function() {
        clearChecklist();
    };

    // clear all button is child of body 
    document.body.appendChild(clearAllButton);
}

displayList()