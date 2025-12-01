function seleccionar(){

    var table = document.getElementById("tabalreseña");
    for (var i=1;i<table.rows.length;i++){

        table.rows[i].onclick= function()
        {
           document.getElementById('codigo').value= this.cells[0].innerHTML;
           document.getElementById('nombre').value= this.cells[1].innerHTML;
           document.getElementById('reseña').value= this.cells[2].innerHTML;
           document.getElementById('correo').value= this.cells[3].innerHTML;
           document.getElementById('puntos').value= this.cells[4].innerHTML;
        };

    }
}

