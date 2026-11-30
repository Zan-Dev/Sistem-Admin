import { select } from '../utils/dom';
import { autoFill } from './autofill-penduduk';

const MIN_CHARS = 2;
const DELAY_MS = 300;

const debounce = (fn, ms) => {
  let timer;
  return (...args) => {
    clearTimeout(timer);
    timer = setTimeout(() => fn(...args), ms);
  };
};

function setupAutocomplete(box) {
  const suffix = box.dataset.autocomplete;
  const searchUrl = box.dataset.url;
  const input = box.querySelector('input');
  const list = box.querySelector('.autocomplete-list');
  let controller;

  const close = () => {
    list.hidden = true;
    list.replaceChildren();
  };

  const render = (items) => {
    if (!items.length) {
      const li = document.createElement('li');
      li.className = 'empty';
      li.textContent = 'Data tidak ditemukan';
      list.replaceChildren(li);
    } else {
      list.replaceChildren(
        ...items.map((item) => {
          const li = document.createElement('li');
          li.dataset.nik = item.nik;
          li.textContent = `${item.nik} - ${item.nama}`;
          return li;
        })
      );
    }
    list.hidden = false;
  };

  const search = debounce(async () => {
    const q = input.value.trim();
    if (q.length < MIN_CHARS) return close();

    controller?.abort(); // batalkan request sebelumnya
    controller = new AbortController();    
    try {
      const res = await fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, {
        signal: controller.signal,
        headers: { Accept: 'application/json' },
      });
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      render(await res.json());
    } catch (err) {
      if (err.name !== 'AbortError') console.error('Pencarian gagal:', err);
    }
  }, DELAY_MS);

  input.addEventListener('input', search);

  list.addEventListener('click', (e) => {
    const li = e.target.closest('li[data-nik]');
    if (!li) return;
    input.value = li.dataset.nik;
    close();
    autoFill(suffix); // isi semua field lain
  });

  document.addEventListener('click', (e) => {
    if (!box.contains(e.target)) close();
  });
}

export function initNikAutocomplete() {
  select('[data-autocomplete]', true).forEach(setupAutocomplete);
}