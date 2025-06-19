const menu = document.getElementById('menu-lable');
const sidebar = document.getElementsByClassName('sidebar')[0];
// const toogle = document.getElementsById('menu-toogle');


menu.addEventListener('click', function(){
    sidebar.classList.toggle('hide');
    // toogle.classList.toggle('active');
    console.log('ok');
});

$('body').on('blur', '.numerical', function(e){
	var val = $(this).val();

	var formatted = groupDigitNonFloat(val);
	$(this).val(formatted);
})

const btnRate = document.getElementById('btnRate');
const dropdown = document.getElementsByClassName('dropdown-list')[0];
if(btnRate){
    btnRate.addEventListener('click', function(){
        dropdown.classList.toggle('hide');
    });
}

// filter tanggal
const searchForm = document.querySelector(".date_search");
if( searchForm){
    searchForm.addEventListener("submit", function(event) {
        event.preventDefault();
        searchByDate();
    });
}


function searchByDate() {
    // Ambil tanggal yang dimasukkan oleh pengguna
    const searchDate = document.getElementById("date").value;
    console.log(searchDate);

    // Ambil semua baris tabel
    const tableRows = document.querySelectorAll("table tr.body-table");

    // Loop melalui setiap baris tabel, mulai dari baris kedua (indeks 1)
    for (let i = 0; i < tableRows.length; i++) {
      // Ambil nilai pada kolom tanggal (misalnya, kolom ketiga)
	    var cells = tableRows[i].querySelectorAll("td");
	    var cellsLenght = cells.length;
	    var found = false;
	    for(let j = 0; j < cellsLenght; j++){
		   const content = cells[j].textContent;
		   if(content.indexOf(searchDate) !== -1){
			 found = true;
		   }
	    }

	    if (found) {
		   tableRows[i].style.display = "";
	    }else{
		   tableRows[i].style.display = "none";
	    }
    }
  }

  // Ambil form pencarian dan tambahkan event listener untuk memanggil fungsi searchByDate() saat form di-submit

// serach data table

// const Search = document.querySelector("#first");

// if(Search){
//     Search.addEventListener("click", function(event) {
//         event.preventDefault();
//         search();
//     });
// }


function search(){
   // Mendapatkan nilai input pencarian
  var input, filter, table, tr, target, i, txtValue;
  input = document.querySelector(".box-search");
  //console.log(input);
  if(input.tagName === "DIV"){
	   filter = input.innerText.toUpperCase();
  }else{
	   filter = input.value.toUpperCase();
  }

    console.log(filter);

  // Mendapatkan tabel dan baris dalam tabel

   table = document.querySelector(".data#data-table");
    // target = table.getElementById('data-table');
    // console.log(table);
    if(table){
        tr = table.getElementsByClassName("body-table");

      for (var i = 0; i < tr.length; i++) {
        var cells = tr[i].getElementsByTagName("td");
        var match = false;
        // loop dari setiap cell yang ada
        for (var j = 0; j < cells.length; j++) {
          var cell = cells[j];
          if (cell.innerHTML.toUpperCase().indexOf(filter) > -1) {
            match = true;
            break;
          }
        }
        tr[i].style.display = match ? "" : "none";
      }
    }


}
if(document.querySelector(".box-search")){
    document.querySelector(".box-search").addEventListener("keyup", function(event) {
      if (event.key === 'Enter' ) {
            search();
        }
    });
}


function search2(){
       // Mendapatkan nilai input pencarian
  var input, filter, table, tr, td, i, txtValue;
  input = document.querySelector(".box-search.second");
 if(input.tagName === "DIV"){
	   filter = input.innerText.toUpperCase();
  }else{
	   filter = input.value.toUpperCase();
  }
    console.log(filter);
  // Mendapatkan tabel dan baris dalam tabel

   table = document.querySelector(".data#data-table1");
    tr = table.getElementsByClassName("body-table");

  for (var i = 0; i < tr.length; i++) {
    var cells = tr[i].getElementsByTagName("td");
    var match = false;
    // loop dari setiap cell yang ada
    for (var j = 0; j < cells.length; j++) {
      var cell = cells[j];
      if (cell.innerHTML.toUpperCase().indexOf(filter) > -1) {
        match = true;
        break;
      }
    }
    tr[i].style.display = match ? "" : "none";
  }

}
document.querySelector(".box-search.second").addEventListener("keyup", function(event) {
  if (event.key === 'Enter' ) {
        search2()
    }
});

function groupDigitNonFloat(num){
	if(typeof num === 'string') num = parseFloat(num);

    if(!num || isNaN(num)) num = 0
    let str = num.toFixed(0).toString().split('.');
    if (str[0].length >= 4) {
        str[0] = str[0].replace(/(\d)(?=(\d{3})+$)/g, '$1.');
    }
    if (str[1] && str[1].length >= 4) {
        str[1] = str[1].replace(/(\d{3})/g, '$1 ');
    }
    return str.join('.');
}

function groupDigitFloat(num){
	if(typeof num === 'string') num = parseFloat(num);

    if(!num || isNaN(num)) num = 0
    let str = num.toFixed(2).toString().split('.');
    if (str[0].length >= 4) {
        str[0] = str[0].replace(/(\d)(?=(\d{3})+$)/g, '$1.');
    }
    if (str[1] && str[1].length >= 4) {
        str[1] = str[1].replace(/(\d{3})/g, '$1 ');
    }
    return str.join('.');
}
