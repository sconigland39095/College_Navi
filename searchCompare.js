//variable tracking number of colleges being compared
var numCompare = 0;

//function for checkboxes to update stored schools for comparison
function setComp(name, id, checkbox) {
    //set expiration time, cookies should last 1 hour if math is correct
    const d = new Date();
    d.setTime(d.getTime() + (60*60*1000));
    let expires = "expires="+ d.toUTCString();

    //comparison; add up to five schools to save as cookies, at 5 schools you cannot add more, if you reclick you delete
    if (checkbox.checked == true && numCompare < 5){
        document.cookie = name + "=" + id + ";path=/";
        numCompare = numCompare + 1;
    }
    else if (checkbox.checked == true && numCompare == 5) {
        checkbox.checked = false;
    }
    else {
        document.cookie = name + "=; expires=" + new Date + ";path=/";
        numCompare = numCompare - 1;
    }

    //if less than 2 schools, button does nothing; if at least 2, button functions.  Have >5 still in just in case
    if (numCompare < 2) {
        //document.getElementById('compSubmit').backgroundColor = '#FF0000';
        document.getElementById('compSubmit').innerText = 'Select Schools';
        document.getElementById('compSubmit').onclick = '';
    }
    else if (numCompare > 5) {
        //document.getElementById('compSubmit').backgroundColor = '#FF0000';
        document.getElementById('compSubmit').innerText = 'Too Many Schools';
        document.getElementById('compSubmit').onclick = '';
    }
    else {
        //document.getElementById('compSubmit').backgroundColor = '#025999';
        document.getElementById('compSubmit').innerText = 'Compare Schools';
        document.getElementById('compSubmit').onclick = function foo(){window.location.href="compare.php";};
    }
}

//list cookies function, for debugging
function listCookies() {
    var theCookies = document.cookie.split(';');
    var aString = '';
    for (var i = 1 ; i <= theCookies.length; i++) {
        aString += i + ' ' + theCookies[i-1] + "\n";
    }
    document.getElementById('yello').value = aString;
}

//delete all cookies
function clearCookies() {
    var theCookies = document.cookie.split(';');
    for (var i = 1; i <= theCookies.length; i++) {
        var name = theCookies[i-1];
        var temp = name.split('=')[0];
        if(temp != 'PHPSESSID'){
            document.cookie = name + "=; expires=" + new Date + ";path=/";
        }
    }
};