function createListItem(college) {
    // create a new listItem
    var listItem = document.createElement('li');
    listItem.className = 'college-item';
    listItem.innerHTML = `${college.name} (Completed: ${college.completed_tasks}/${college.total_tasks})`;

    // create the dropdown section and append it to the listItem
    var dropdownContent = createDropdownContent(college);
    var separator = createSeparator();
    0
    listItem.appendChild(separator);
    listItem.appendChild(dropdownContent);

    // create the remove button and append it to the listItem
    var removeButton = createRemoveButton(college.name);
    listItem.appendChild(removeButton);

    // add a click event that will toggle the visibility of the dropdown
    listItem.addEventListener('click', function () {
        toggleDropdown(dropdownContent, separator);
    });

    // create the completetion doughnut chart
    createDoughnutChart(college, listItem);

    return listItem;
}

function createDropdownContent(college) {
    // create the dropdown div
    var dropdownContent = document.createElement('div');
    dropdownContent.className = 'dropdown-content';
    dropdownContent.style.display = 'none';

    // create the container for both the text and chart
    var textAndChartContainer = document.createElement('div');
    textAndChartContainer.className = 'text-and-chart-container';

    // create the text container and the chart container
    var textContainer = createTextContainer(college);
    var chartContainer = createChartContainer(college);

    // append both to their parent container
    textAndChartContainer.appendChild(textContainer);
    textAndChartContainer.appendChild(chartContainer);

    // append the parent container to the dropdown div
    dropdownContent.appendChild(textAndChartContainer);

    return dropdownContent;
}

// does not currenlty use the given college, because that data does not exist yet
function createTextContainer(college) {
    // create the text container
    var textContainer = document.createElement('div');
    textContainer.className = 'text-container';

    // display the current task
    var currentTaskLabel = document.createElement('p');
    currentTaskLabel.textContent = 'Current Task: <CURRENT TASK>';

    // display the information pertaining to your currnet step
    var collegeText = document.createElement('p');
    collegeText.textContent = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.';

    // append text to container
    textContainer.appendChild(currentTaskLabel);
    textContainer.appendChild(collegeText);

    return textContainer;
}

function createChartContainer(college) {
    // create chart container
    var chartContainer = document.createElement('div');
    chartContainer.className = 'chart-container';

    // create chart canvas
    var chartCanvas = document.createElement('canvas');
    chartContainer.appendChild(chartCanvas);

    // create percentage at bottom of chart
    var percentageLabel = document.createElement('div');
    percentageLabel.className = 'percentage-label';
    percentageLabel.textContent = calculatePercentage(college.completed_tasks, college.total_tasks) + '%';

    chartContainer.appendChild(percentageLabel);

    return chartContainer;
}

function createSeparator() {
    // add separator between college name and dropdown content
    var separator = document.createElement('hr');
    separator.className = 'dropdown-separator';
    separator.style.display = 'none';
    return separator;
}

function createRemoveButton(collegeName) {
    // add remove button to remove college from list
    var removeButton = document.createElement('button');
    removeButton.textContent = 'Remove';
    removeButton.onclick = function (event) {
        event.stopPropagation();
        removeFromChecklist(collegeName);
    };
    return removeButton;
}

function createDoughnutChart(college, listItem) {
    var chartCanvas = listItem.querySelector('.chart-container canvas');

    new Chart(chartCanvas.getContext('2d'), {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [college.completed_tasks, college.total_tasks - college.completed_tasks],
                backgroundColor: ['#56b95d', '#7a7a7a'], // [filled: green], [background: gray]
            }]
        },
        options: {
            cutoutPercentage: 70,
        }
    });
}

function displayList() {
    // find the checklist element and clear the existing contents
    var checklistElement = document.getElementById('checklist');
    checklistElement.innerHTML = '';

    // for each college, create a a new list item then append it to the checklist
    checklist.forEach(function (college) {
        var listItem = createListItem(college);
        checklistElement.appendChild(listItem);
    });
}

function toggleDropdown(dropdownContent, separator) {
    dropdownContent.style.display = (dropdownContent.style.display === 'block') ? 'none' : 'block';
    separator.style.display = (dropdownContent.style.display === 'block') ? 'block' : 'none';
}

function calculatePercentage(completed, total) {
    return Math.round((completed / total) * 100);
}

// display college list
displayList();