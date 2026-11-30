import { select, on } from '../utils/dom';

export async function previewPDF(  ){
    const form = select('#register-form');
    const button = select('#previewButton');
    const loading = select('#pdfLoading');
    const preview = select('#pdfPreview');
    const frame = select('#pdfFrame');

    if (!(form instanceof HTMLFormElement)) {
        console.error('Form #register-form tidak ditemukan atau bukan elemen form.');
        return;
    }
    const formData = new FormData(form);    
    const csrfToken = select('meta[name="csrf-token"]')?.content;
    loading.style.display = 'flex';
    button.disabled = true;
    button.textContent = 'Memproses...';

    try {
        const response = await fetch('/generate-pdf', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/pdf',
            },
            body: formData,
        });

        const contentType = response.headers.get('content-type') || '';

        console.log('Status:', response.status);
        console.log('URL:', response.url);
        console.log('Content-Type:', contentType);

        if (!response.ok || !contentType.includes('application/pdf')) {
            const errorText = await response.text();

            console.error('Respons bukan PDF:', errorText);
            alert('Laravel tidak mengembalikan PDF. Periksa Console dan laravel.log.');
            return;
        }

        const blob = await response.blob();
        const pdfUrl = URL.createObjectURL(blob);

        const oldPdfUrl = frame.dataset.pdfUrl;
        
        frame.src = pdfUrl;
        frame.dataset.pdfUrl = pdfUrl;

        preview.style.display = 'block';

        if (oldPdfUrl) {
            URL.revokeObjectURL(oldPdfUrl);
        }

        
    }
    catch (error) {
        console.error('Gagal membuat preview PDF:', error);

        alert(
            'Terjadi kesalahan saat membuat preview PDF. ' +
            'Silakan periksa koneksi atau log Laravel.'
        );
    } finally {
        // Selalu sembunyikan loading, baik berhasil maupun gagal
        loading.style.display = 'none';

        // Aktifkan kembali tombol
        button.disabled = false;
        button.textContent = 'Preview PDF';
    }    
}

export function initPreviewPDF() {
    on('click', '#previewButton', (e) => {
        e.preventDefault();
        previewPDF();
    });

    on('click', '#downloadPDFButton', (e) => {
        e.preventDefault();
        const frame = select('#pdfFrame');
        const pdfUrl = frame.dataset.pdfUrl;

        if (pdfUrl) {
            const a = document.createElement('a');
            a.href = pdfUrl;
            a.download = 'preview.pdf';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    });
}