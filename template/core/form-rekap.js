document.addEventListener('DOMContentLoaded', function () {
  const yearTable = document.getElementById('yearTable');
  const modalData = document.getElementById('modalData');
  const modalYearText = document.getElementById('modalYear');
  const searchContainer = document.getElementById('searchContainer');
  const modalElement = document.getElementById('rekapModal');
  document.body.appendChild(modalElement);

  const bootstrapModal = new bootstrap.Modal(modalElement, {
    backdrop: true,
    keyboard: true
  });

  modalElement.addEventListener('hidden.bs.modal', function () {
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(b => b.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
  });

  fetch('component/rekap-tahunan.php')
    .then(response => {
      if (!response.ok) throw new Error('File PHP tidak ditemukan atau Server Error');
      return response.json();
    })
    .then(data => {
      let html = '';

      if (data.length === 0) {
        html = '<tr><td colspan="2" class="text-center text-muted">Belum ada data absensi tercatat.</td></tr>';
      } else {
        data.forEach(year => {
          html += `
                    <tr>
                        <td><strong>${year}</strong></td>
                        <td><button class='btn btn-outline-primary btn-sm lihat-btn' data-year='${year}'>Lihat Detail</button></td>
                    </tr>`;
        });
      }
      yearTable.innerHTML = html;
    })
    .catch(err => {
      console.error('Error fetching years:', err);
      yearTable.innerHTML = `<tr><td colspan="2" class="text-center text-danger">Gagal memuat data tahun: ${err.message}</td></tr>`;
    });

  yearTable.addEventListener('click', function (e) {
    if (e.target.classList.contains('lihat-btn')) {
      const year = e.target.getAttribute('data-year');
      loadYearDetail(year);
    }
  });

  function loadYearDetail(year) {
    modalYearText.textContent = year;
    modalData.innerHTML = '<tr><td colspan="8" class="text-center">Memuat data...</td></tr>';
    bootstrapModal.show();

    fetch(`component/rekap-tahunan.php?year=${year}`)
      .then(response => response.json())
      .then(data => {
        renderTable(data);
        setupSearch();
      })
      .catch(err => {
        modalData.innerHTML = '<tr><td colspan="8" class="text-danger">Gagal memuat data.</td></tr>';
      });
  }

  function renderTable(data) {
    let rows = '';
    data.forEach(record => {
      const folder = (record.sumber === 'visit') ? 'visit/' : 'absensi/';
      const namaFile = record.foto_absensi ? record.foto_absensi.split('/').pop() : '';
      const fotoUrl = namaFile ? `../clockin-api/storage/${folder}${namaFile}` : null;

      rows += `
            <tr>
                <td>${record.karyawan_id}</td>
                <td>${record.nama_karyawan}</td>
                <td>${record.jabatan}</td>
                <td>${record.tanggal_hadir}</td>
                <td>${record.jam_absen_masuk}</td>
                <td>${record.jam_absen_keluar || '-'}</td>
                <td>${record.sumber}</td>
                <td class="text-center">
                    ${fotoUrl ?
          `<img src="${fotoUrl}" width="50" class="img-thumbnail zoomable" 
                         onerror="this.src='https://placehold.co/50x50?text=404';" 
                         onclick="window.open('${fotoUrl}')">`
          : '<span class="text-muted small">No Photo</span>'}
                </td>
            </tr>`;
    });
    modalData.innerHTML = rows;
  }

  function exportModalTableToExcel() {
    const year = modalYearText.textContent || new Date().getFullYear();
    const table = modalElement.querySelector('table');
    if (!table) return;

    const tableClone = table.cloneNode(true);

    const wb = XLSX.utils.table_to_book(tableClone, { sheet: 'Rekap' });
    try {
      const ws = wb.Sheets[wb.SheetNames[0]];
      ws['!cols'] = [
        { wch: 6 }, 
        { wch: 30 }, 
        { wch: 20 }, 
        { wch: 14 }, 
        { wch: 12 }, 
        { wch: 12 }, 
        { wch: 10 }
      ];
    } catch (e) {
      console.warn('Could not set column widths for export', e);
    }

    XLSX.writeFile(wb, `Rekap_${year}.xlsx`);
  }

  const exportBtn = document.getElementById('exportRekapBtn');
  if (exportBtn) {
    exportBtn.addEventListener('click', function () {
      exportModalTableToExcel();
    });
  }

  function setupSearch() {
    if (!document.getElementById('modalSearch')) {
      searchContainer.innerHTML = `
                <input type="text" id="modalSearch" class="form-control" placeholder="Cari di rekap ini...">
            `;
      document.getElementById('modalSearch').oninput = function () {
        const term = this.value.toLowerCase();
        const rows = modalData.querySelectorAll('tr');
        rows.forEach(row => {
          row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
        });
      };
    } else {
      document.getElementById('modalSearch').value = '';
    }
  }
});