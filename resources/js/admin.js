import './admin/components';
import './app';
import 'trix';
import 'trix/dist/trix.css';

/* Blokir lampiran file di editor Trix: gambar artikel memakai kolom sampul */
document.addEventListener('trix-file-accept', (e) => e.preventDefault());
