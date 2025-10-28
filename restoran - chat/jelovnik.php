<?php
session_start();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <link rel="icon" type="image/x-icon" href="/slike/logo.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php include 'header.php'; ?>
<?php if(isset($_SESSION['uloga']) && $_SESSION['uloga'] === 'admin'): ?>
    <div class="text-center mb-3">
        <button class="btn btn-success" data-toggle="modal" data-target="#addModal">Dodaj novo jelo</button>
    </div>
<?php endif; ?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Ponuda jelovnika</h2>

    <!-- Filter -->
    <div class="d-flex justify-content-center mb-4 flex-wrap">
        <button class="btn btn-primary me-2 filter-btn" data-category="all">Sve</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Predjelo">Predjelo</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Tjestenina">Tjestenina</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Juhe">Juhe</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Obrok salate">Obrok salate</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Riba">Riba</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Pizze">Pizze</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Glavna jela">Glavna jela</button>
        <button class="btn btn-outline-primary me-2 filter-btn" data-category="Deserti">Deserti</button>
    </div>

    <!-- Pretraga -->
    <div class="d-flex justify-content-center mb-4">
        <input type="text" id="searchInput" class="form-control w-50" placeholder="Pretraži jelo...">
    </div>


    <!-- Ponude -->
    <div class="row" id="ponude"></div>
</div>

<!-- Modal za uređivanje -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Uredi jelo</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="editForm">
          <input type="hidden" id="editId">

          <div class="form-group">
            <label>Naziv</label>
            <input type="text" id="editNaziv" class="form-control">
          </div>

          <div class="form-group">
            <label>Opis</label>
            <textarea id="editOpis" class="form-control"></textarea>
          </div>

          <div class="form-group">
            <label>Cijena (€)</label>
            <input type="number" step="0.01" id="editCijena" class="form-control">
          </div>

          <div class="form-group">
            <label>Slika (URL)</label>
            <input type="text" id="editSlika" class="form-control">
          </div>

          <div class="form-group">
            <label>Kategorija</label>
            <select id="editKategorija" class="form-control">
              <option value="Predjelo">Predjelo</option>
              <option value="Tjestenina">Tjestenina</option>
              <option value="Juhe">Juhe</option>
              <option value="Obrok salate">Obrok salate</option>
              <option value="Riba">Riba</option>
              <option value="Pizze">Pizze</option>
              <option value="Glavna jela">Glavna jela</option>
              <option value="Deserti">Deserti</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary">Spremi</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Modal za dodavanje jela -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Dodaj novo jelo</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="addForm">
          <div class="form-group">
            <label>Naziv</label>
            <input type="text" id="addNaziv" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Opis</label>
            <textarea id="addOpis" class="form-control" required></textarea>
          </div>
          <div class="form-group">
            <label>Cijena (€)</label>
            <input type="number" step="0.01" id="addCijena" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Slika (URL)</label>
            <input type="text" id="addSlika" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Kategorija</label>
            <select id="addKategorija" class="form-control" required>
              <option value="Predjelo">Predjelo</option>
              <option value="Tjestenina">Tjestenina</option>
              <option value="Juhe">Juhe</option>
              <option value="Obrok salate">Obrok salate</option>
              <option value="Riba">Riba</option>
              <option value="Pizze">Pizze</option>
              <option value="Glavna jela">Glavna jela</option>
              <option value="Deserti">Deserti</option>
            </select>
          </div>
          <button type="submit" class="btn btn-success">Dodaj</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Kontakt -->
<div class="contact-imfo-box">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <i class="fa fa-volume-control-phone"></i>
                <div class="overflow-hidden">
                    <h4>Telefon</h4>
                    <p class="lead">091 33 55 302</p>
                </div>
            </div>
            <div class="col-md-4">
                <i class="fa fa-envelope"></i>
                <div class="overflow-hidden">
                    <h4>Email</h4>
                    <p class="lead">restoran@gmail.com</p>
                </div>
            </div>
            <div class="col-md-4">
                <i class="fa fa-map-marker"></i>
                <div class="overflow-hidden">
                    <h4>Lokacija</h4>
                    <p class="lead">Vukovarska 5, Osijek</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer-area bg-f">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <h3>O nama</h3>
                <p>U elegantnom ambijentu restorana uživajte u izboru gotovih jela, jela po narudžbi te izboru specijaliteta sa roštilja na drveni ugljen. U sklopu restorana Lipa nalazi se dvorana u kojoj, osim klasičnih ručkova organiziramo i sve vrste svečanosti.</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3>Radno vrijeme</h3>
                <p><span class="text-color">Ponedjeljak-Petak:</span> 9:00 h - 22:00 h</p>
                <p><span class="text-color">Subota-Nedjelja:</span> 12:00 h - 21:00 h</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3>Kontakt informacije</h3>
                <p class="lead">Vukovarska 5, Osijek</p>
                <p class="lead"><a href="#">091 33 55 302</a></p>
                <p><a href="#"> restoranlipa@gmail.com</a></p>
            </div>
            <div class="col-lg-3 col-md-6">
                   <h3>Pretplatite se</h3>
    <div class="subscribe_form">
        <form id="subscribe-form">
            <input name="email" id="subs-email" class="form_input" placeholder="Email Adresa..." type="email" required>
            <button type="submit" class="submit">PRETPLATI SE</button>
        </form>
        <div id="subscribe-message" style="margin-top:10px;color:green;"></div>
    </div>
</div>
			</div>
		</div>
		
		<div class="copyright">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<p class="company-name">&copy; Anastasia Šmrčković</p>
					</div>
				</div>
			</div>
		</div>
		
	</footer>
	<!-- Kraj podnožja -->

<!-- JS skripte -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Provjeravam je li korisnik admin (ovo dolazi iz PHP-a kroz session)
const isAdmin = <?php echo isset($_SESSION['uloga']) && $_SESSION['uloga'] === 'admin' ? 'true' : 'false'; ?>;

// Dohvaćam elemente iz DOM-a
const ponudeDiv = document.getElementById('ponude');  // ovdje ću prikazati sve proizvode
const searchInput = document.getElementById('searchInput');  // input za pretragu
const filterButtons = document.querySelectorAll('.filter-btn');  // svi gumbi za filtriranje po kategoriji
let selectedCategory = 'all'; // početno je prikazana kategorija "sve"

// Funkcija koja dohvati proizvode iz baze preko PHP-a
function fetchProizvodi() {
    const search = encodeURIComponent(searchInput.value.trim()); // dohvaćam što je korisnik upisao u search

    // Zovem get_proizvodi.php i šaljem kategoriju i search
    fetch(`get_proizvodi.php?category=${selectedCategory}&search=${search}`)
        .then(res => res.json())
        .then(data => {
            ponudeDiv.innerHTML = '';  // brišem staru listu

            // Ako nema rezultata
            if (data.length === 0) {
                ponudeDiv.innerHTML = '<p class="text-center">Nema proizvoda za odabrane kriterije.</p>';
                return;
            }

            // Inače prolazim kroz svaki proizvod i kreiram karticu
            data.forEach(p => {
                const card = document.createElement('div');
                card.className = 'col-md-4 mb-4 ponuda';
                card.dataset.category = p.kategorija;
                card.dataset.name = p.naziv;

                // Kartica proizvoda s opcijama za admina (uredi/obriši)
                card.innerHTML = `
                    <div class="card h-100 shadow-sm">
                        <img src="${p.slika}" class="card-img-top" alt="${p.naziv}" 
                             onerror="this.src='slike/placeholder.png'">
                        <div class="card-body">
                            <h5 class="card-title">${p.naziv}</h5>
                            <p class="card-text">${p.opis}</p>
                            <p class="card-text"><strong>Cijena: ${p.cijena} €</strong></p>
                            ${isAdmin ? `
                                <button class="btn btn-warning btn-sm mt-2" onclick="urediProizvod(${p.id})">Uredi</button>
                                <button class="btn btn-danger btn-sm mt-2" onclick="obrisiProizvod(${p.id})">Obriši</button>
                            ` : ''}
                        </div>
                    </div>
                `;

                ponudeDiv.appendChild(card);
            });
        })
        .catch(err => console.error("Greška kod dohvata proizvoda:", err));
}

// Update filter dugmadi
function updateFilterButtons() {
    filterButtons.forEach(btn => {
        if (btn.dataset.category === selectedCategory) {
            btn.classList.add('btn-primary');
            btn.classList.remove('btn-outline-primary');
        } else {
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-outline-primary');
        }
    });
}

// Event listeneri za filtere
filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        selectedCategory = btn.dataset.category;  // kad kliknem gumb, mijenjam kategoriju
        updateFilterButtons();
        fetchProizvodi(); // ponovno učitavam proizvode
    });
});

// Event listener za pretragu
searchInput.addEventListener('input', fetchProizvodi);

// Kod se pokreće kad se stranica prvi put učita
updateFilterButtons();
fetchProizvodi();

// Funkcija za uređivanje proizvoda (dohvaća podatke i otvara modal)
function urediProizvod(id) {
    fetch(`dohvati_proizvod.php?id=${id}`)
        .then(res => res.json())
        .then(p => {
            document.getElementById('editId').value = p.id;
            document.getElementById('editNaziv').value = p.naziv;
            document.getElementById('editOpis').value = p.opis;
            document.getElementById('editCijena').value = p.cijena;
            document.getElementById('editSlika').value = p.slika;
            document.getElementById('editKategorija').value = p.kategorija;
            $('#editModal').modal('show'); // otvaram Bootstrap modal
        });
}

// Funkcija za brisanje proizvoda (s potvrdom)
function obrisiProizvod(id) {
    if (!confirm("Jeste li sigurni da želite obrisati ovo jelo?")) return;
    fetch('obrisi_proizvod.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg); // prikazujem poruku iz PHP-a
        fetchProizvodi(); // ponovno učitavam proizvode
    })
    .catch(err => console.error("Greška kod brisanja proizvoda:", err));
}

// Slanje forme za uređivanje proizvoda
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const data = {
        id: document.getElementById('editId').value,
        naziv: document.getElementById('editNaziv').value,
        opis: document.getElementById('editOpis').value,
        cijena: document.getElementById('editCijena').value,
        slika: document.getElementById('editSlika').value,
        kategorija: document.getElementById('editKategorija').value
    };
    fetch('azuriraj_proizvod.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        $('#editModal').modal('hide');
        fetchProizvodi();
    });
});

// Slanje forme za dodavanje novog proizvoda
document.getElementById('addForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const data = {
        naziv: document.getElementById('addNaziv').value,
        opis: document.getElementById('addOpis').value,
        cijena: document.getElementById('addCijena').value,
        slika: document.getElementById('addSlika').value,
        kategorija: document.getElementById('addKategorija').value
    };

    fetch('dodaj_proizvod.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        $('#addModal').modal('hide'); // zatvaram modal
        document.getElementById('addForm').reset(); // čistim formu
        fetchProizvodi();
    });
});

// AJAX pretplata (koristi jQuery)
$(document).ready(function(){
    $('#subscribe-form').submit(function(e){
        e.preventDefault(); // sprječavam reload stranice

        var email = $('#subs-email').val();

        $.ajax({
            url: 'pretplata.php',
            type: 'POST',
            data: {email: email},
            success: function(response){
                $('#subscribe-message').html(response); // prikaži poruku
                $('#subs-email').val(''); // očisti input nakon uspjeha
            },
            error: function(){
                $('#subscribe-message').html('Došlo je do greške. Pokušajte ponovno.');
            }
        });
    });
});

</script>

</body>
</html>