
function unformatTime(time) {
    time = time.split(" ");
    var newTime, j;
    k = 0;
    newTime = [];
    for (var i = 0; i < time.length; i++) {
        for (var j = 0; j < time[i].length; j++) {
            if (time[i][j] >= 0 && time[i][j] <= 9) {
                newTime.push(parseInt(time[i]));
                k++;
                break;
            }
        }
    }

    var result = -100;
    switch (newTime.length * 1) {
        case 1:
            result = newTime[0] * 1;
            break;
        case 2:
            result = (newTime[0] * 60);
            result += newTime[1] * 1;
            break;
        case 3:
            newTime[0] *= 3600;
            newTime[1] *= 60;
            result = newTime[2] * 1;
            result += newTime[1] * 1;
            result += newTime[0] * 1;
            break;
    }
    return parseInt(result);
}

function sortTable(col, order) {
    var index, table, rows, switching, i, x, y, shouldSwitch;

    if (col == "time") {
        index = 2;
    } else
        index = col;
    table = document.getElementById("reportTable");
    switching = true;

    while (switching) {
        switching = false;
        //Get rows with data and loop through all of them
        rows = table.rows;
        for (i = 1; i < (rows.length - 1); i++) {
            shouldSwitch = false;
            //Get two adjacent rows, then compare
            x = rows[i].getElementsByTagName("TD")[index];
            y = rows[i + 1].getElementsByTagName("TD")[index];

            if (col == "time") {
                if (unformatTime(x.innerHTML.toLowerCase()) < unformatTime(y.innerHTML.toLowerCase())) {
                    // If swap needed, mark as a switch and break the loop to switch and restart
                    shouldSwitch = true;
                    break;
                }
            } else if (order == 0) {
                if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
                    // If swap needed, mark as a switch and break the loop to switch and restart
                    shouldSwitch = true;
                    break;
                }
            } else if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
                // If swap needed, mark as a switch and break the loop to switch and restart
                shouldSwitch = true;
                break;
            }

        }
        if (shouldSwitch) {
            //Make switch and mark sentinel value as true to restart the sorting loop
            rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
            switching = true;
        }
    }
}

function filter(){
    var input,filter,tab,tr,td,rowTxt;
    
    //Get input in filter box
    input = document.getElementById("input");
    filter = input.value.toUpperCase();
    //Get table elements
    tab = document.getElementById("reportTable");
    tr = tab.getElementsByTagName("tr");

    for (var i = 0; i < tr.length; i++){
        
        //Get each row's text
        td = tr[i].getElementsByTagName("td")[0];
        if (td){
            
            rowTxt = td.textContent || td.innerText;
            //Then see if filter values exist in text value
            if (rowTxt.toUpperCase().indexOf(filter) > -1){
                tr[i].style.display = "";
                
            }else tr[i].style.display = "none"; //If not, don't display
        }
    }
}