function createListItem(college) {
    // create a new listItem
    var listItem = document.createElement('li');
    listItem.className = 'college-item';
    listItem.id = `school-${college.schoolID}`;

    // Create a header element within the listItem
    var header = document.createElement('div');
    header.className = 'list-item-header';

    if (college.isApplied == 1) {
        listItem.classList.add('completed');
    }

    header.innerHTML = `${college.name}, Status: ${college.isApplied == 1 ? 'COMPLETE' : 'INCOMPLETE'}`;

    // create the dropdown section and append it to the listItem
    var dropdownContent = createDropdownContent(college, listItem);

    listItem.appendChild(header); // Append the header to the listItem
    listItem.appendChild(dropdownContent);

    // click hides and shows dropdown
    listItem.addEventListener('click', function (event) {
        var headerBoundingBox = header.getBoundingClientRect();
        var clickX = event.clientX - headerBoundingBox.left;
        var clickY = event.clientY - headerBoundingBox.top;

        if (clickX >= 0 && clickX <= headerBoundingBox.width && clickY >= 0 && clickY <= headerBoundingBox.height) {
            toggleDropdown(dropdownContent);
        }
    });

    return listItem;
}

function createDropdownContent(college, listItem) {
    // create the dropdown div
    var dropdownContent = document.createElement('div');
    dropdownContent.className = 'dropdown-content';
    dropdownContent.style.display = 'none';

    // create the container for both the text and chart
    var textAndChartContainer = document.createElement('div');
    textAndChartContainer.className = 'text-and-chart-container';

    // create the text container and the chart container
    var textContainer = createTextContainer(college);
    var chartContainer = createChartContainer(college, listItem);

    // append both to their parent container
    textAndChartContainer.appendChild(textContainer);
    textAndChartContainer.appendChild(chartContainer);

    // append the parent container to the dropdown div
    dropdownContent.appendChild(textAndChartContainer);

    return dropdownContent;
}


function createTextContainer(college) {
    // create the text container
    var textContainer = document.createElement('div');
    textContainer.className = 'text-container';
    textContainer.style.width = '75%';

    // display the current task
    var currentTaskLabel = document.createElement('h2');
    currentTaskLabel.textContent = `Apply to ${college.name}`;

    var collegeURL = document.createElement('a');
    collegeURL.href = `https://${college.url}`;
    collegeURL.textContent = college.url;
    collegeURL.style.display = 'block';

    var collegeText = document.createElement('p');
    collegeText.textContent = "Use the institution link above, or see if it's on CommonApp. Once you're done, come back here and document your progress!";

    // append text to container
    textContainer.appendChild(currentTaskLabel);
    textContainer.appendChild(collegeURL);
    textContainer.appendChild(collegeText);

    return textContainer;
}


function createChartContainer(college, listItem) {
    // create chart container
    var chartContainer = document.createElement('div');
    chartContainer.className = 'chart-container';
    chartContainer.style.width = '25%';
    chartContainer.id = `chartContainer-${college.schoolID}`;

    // create chart canvas
    var chartCanvas = document.createElement('canvas');
    chartContainer.appendChild(chartCanvas);

    return chartContainer;
}


function clearList() {
    // find the checklist element and clear the existing contents
    var checklistElement = document.getElementById('checklist');
    checklistElement.innerHTML = '';
}

function toggleDropdown(dropdownContent) {
    dropdownContent.style.display = (dropdownContent.style.display === 'block') ? 'none' : 'block';
}

function displayProgress(completed, total) {
    var schoolTitleElement = document.getElementById('schoolChecklist');
    var titleElement = document.getElementById('mainTitle');
    var newTextElement = document.getElementById('progressText'); // Assuming an id for easy identification

    if (!newTextElement) {
        newTextElement = document.createElement('h3');
        newTextElement.id = 'progressText'; // Set an id for easy identification
        schoolTitleElement.insertBefore(newTextElement, schoolTitleElement.firstChild);
    }

    if (total !== 0) {
        newTextElement.textContent = `School Checklist ${completed} / ${total}`;
    } else {
        newTextElement.textContent = `School Checklist 0%`;
    }
}

// display college list
function displayCollege(collegeName, collegeURL, isCompleted, schoolNum){
    //college object
    var college = {
        name: collegeName,
        url: collegeURL,
        isApplied: isCompleted,
        schoolID: schoolNum
    };

    var checklistElement = document.getElementById('checklist');
    var listItem = createListItem(college);
    checklistElement.appendChild(listItem);
}

clearList();