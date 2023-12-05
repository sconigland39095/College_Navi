function setComp(name, id) {
    const d = new Date();
    d.setTime(d.getTime() + (60*60*1000));
    let expires = "expires="+ d.toUTCString();
    document.cookie = name + "=" + id + ";path=/";
    document.getElementById("compSubmit").style.backgroundColor = "#000000";

}

function listCookies() {
    var theCookies = document.cookie.split(';');
    var aString = '';
    for (var i = 1 ; i <= theCookies.length; i++) {
        aString += i + ' ' + theCookies[i-1] + "\n";
    }
    document.getElementById('yello').value = aString;
}

function clearCookies() {
    var theCookies = document.cookie.split(';');
    for (var i = 1; i <= theCookies.length; i++) {
        var name = theCookies[i-1];
        var temp = name.split('=')[0];
        document.cookie = name + "=; expires=" + new Date + ";path=/";
    }
};