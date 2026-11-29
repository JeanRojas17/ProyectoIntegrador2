(function () {
  const VIA_TIPOS = ['Calle','Carrera','Avenida','Avenida Calle','Avenida Carrera','Diagonal','Transversal','Circular','Autopista','Variante','Kilómetro'];

  function parseDireccion(str) {
    if (!str || !str.trim()) return null;
    const s = str.trim().replace(/\s+/g, ' ');
    const re = /^(?<tipo>Calle|Carrera|Avenida Calle|Avenida Carrera|Avenida|Diagonal|Transversal|Circular|Autopista|Variante|Kil[oó]metro)\s+(?<via>\d{1,4})\s*(?<letra>[A-Z])?\s*(?<bis>Bis)?\s*(?<cuadrante>Norte|Sur|Este|Oeste)?\s*#\s*(?<placa>\d{1,4})\s*(?<letraPlaca>[A-Z])?\s*-\s*(?<final>\d{1,3})(?<resto>(?:\s*,\s*.+)?)\s*$/i;
    const m = s.match(re);
    if (!m) return null;
    const g = m.groups;
    const tipoNorm = VIA_TIPOS.find(t => t.toLowerCase() === g.tipo.toLowerCase()) || (g.tipo.toLowerCase().startsWith('kil') ? 'Kilómetro' : null);
    if (!tipoNorm) return null;
    let complemento = '', barrio = '';
    if (g.resto) {
      const parts = g.resto.split(',').map(p => p.trim()).filter(Boolean);
      if (parts.length === 1) barrio = parts[0];
      else if (parts.length >= 2) { barrio = parts[parts.length - 1]; complemento = parts.slice(0, -1).join(', '); }
    }
    return {
      tipo: tipoNorm, via: g.via, letra: g.letra ? g.letra.toUpperCase() : '',
      bis: g.bis ? 'Bis' : '',
      cuadrante: g.cuadrante ? g.cuadrante.charAt(0).toUpperCase() + g.cuadrante.slice(1).toLowerCase() : '',
      placa: g.placa, letraPlaca: g.letraPlaca ? g.letraPlaca.toUpperCase() : '',
      final: g.final, complemento, barrio
    };
  }

  function buildDireccion(d) {
    const tipo = (d.tipo || '').trim(), via = (d.via || '').trim(), letra = (d.letra || '').trim();
    const bis = (d.bis || '').trim(), cuadrante = (d.cuadrante || '').trim();
    const placa = (d.placa || '').trim(), letraPlaca = (d.letraPlaca || '').trim(), final = (d.final || '').trim();
    const complemento = (d.complemento || '').trim(), barrio = (d.barrio || '').trim();
    if (!tipo && !via && !placa && !final && !barrio && !complemento && !letra && !bis && !cuadrante && !letraPlaca) return '';
    let left = [tipo, via + letra].filter(Boolean).join(' ').replace(/\s+/g, ' ').trim();
    if (bis) left += ' ' + bis;
    if (cuadrante) left += ' ' + cuadrante;
    let right = placa + letraPlaca;
    if (final) right += '-' + final;
    let addr = '';
    if (left) addr += left;
    if (right && right !== '-') addr += ' #' + right;
    if (complemento) addr += ', ' + complemento;
    if (barrio) addr += ', ' + barrio;
    return addr.replace(/\s+/g, ' ').trim();
  }

  function digitsOnly(el, maxLen) {
    el.addEventListener('input', function () {
      let v = this.value.replace(/\D/g, '');
      if (maxLen) v = v.slice(0, maxLen);
      this.value = v;
    });
  }

  function initOne(root) {
    if (root.dataset.dcInit) return;
    root.dataset.dcInit = '1';
    const finalInput = root.querySelector('.dc-final');
    const preview = root.querySelector('.dc-preview');
    const errorBox = root.querySelector('.dc-error');
    const required = root.dataset.dcRequired === '1';
    const initial = (root.dataset.dcValue || '').trim();

    const fields = {
      tipo: root.querySelector('[data-dc="tipo"]'),
      via: root.querySelector('[data-dc="via"]'),
      letra: root.querySelector('[data-dc="letra"]'),
      bis: root.querySelector('[data-dc="bis"]'),
      cuadrante: root.querySelector('[data-dc="cuadrante"]'),
      placa: root.querySelector('[data-dc="placa"]'),
      letraPlaca: root.querySelector('[data-dc="letraPlaca"]'),
      final: root.querySelector('[data-dc="final"]'),
      complemento: root.querySelector('[data-dc="complemento"]'),
      barrio: root.querySelector('[data-dc="barrio"]')
    };

    digitsOnly(fields.via, 4);
    digitsOnly(fields.placa, 4);
    digitsOnly(fields.final, 3);

    const getData = () => ({
      tipo: fields.tipo.value, via: fields.via.value, letra: fields.letra.value,
      bis: fields.bis.value, cuadrante: fields.cuadrante.value,
      placa: fields.placa.value, letraPlaca: fields.letraPlaca.value, final: fields.final.value,
      complemento: fields.complemento.value, barrio: fields.barrio.value
    });

    const setData = (d) => {
      fields.tipo.value = d.tipo || ''; fields.via.value = d.via || ''; fields.letra.value = d.letra || '';
      fields.bis.value = d.bis || ''; fields.cuadrante.value = d.cuadrante || '';
      fields.placa.value = d.placa || ''; fields.letraPlaca.value = d.letraPlaca || ''; fields.final.value = d.final || '';
      fields.complemento.value = d.complemento || ''; fields.barrio.value = d.barrio || '';
    };

    function clearErrors() {
      errorBox.textContent = ''; errorBox.style.display = 'none';
      root.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    }

    function sync() {
      const addr = buildDireccion(getData());
      finalInput.value = addr;
      preview.textContent = addr || '—';
      clearErrors();
    }

    function validate() {
      clearErrors();
      const d = getData();
      const empty = !d.tipo && !d.via && !d.placa && !d.final && !d.complemento && !d.barrio && !d.letra && !d.bis && !d.cuadrante && !d.letraPlaca;
      if (!required && empty) { finalInput.value = ''; preview.textContent = '—'; return true; }
      const missing = [];
      if (!d.tipo) { missing.push('Tipo de vía'); fields.tipo.classList.add('is-invalid'); }
      if (!d.via) { missing.push('Número de vía'); fields.via.classList.add('is-invalid'); }
      if (!d.placa) { missing.push('Número de placa'); fields.placa.classList.add('is-invalid'); }
      if (!d.final) { missing.push('Número final'); fields.final.classList.add('is-invalid'); }
      if (missing.length) {
        errorBox.textContent = 'Faltan campos obligatorios: ' + missing.join(', ') + '.';
        errorBox.style.display = 'block';
        return false;
      }
      return true;
    }

    if (initial) {
      const parsed = parseDireccion(initial);
      if (parsed) setData(parsed);
      else { // formato no estándar: intentar no perder dato, colocarlo en complemento/barrio no es correcto; lo preservamos en preview/hidden
        finalInput.value = initial;
        preview.textContent = initial;
        // dejar campos vacíos pero mantener hidden; si el usuario edita, se reconstruye
        root.dataset.dcRawFallback = initial;
      }
    }
    sync();
    if (initial && !parseDireccion(initial)) { finalInput.value = initial; preview.textContent = initial; }

    Object.values(fields).forEach(el => {
      el.addEventListener('input', function () { delete root.dataset.dcRawFallback; sync(); });
      el.addEventListener('change', function () { delete root.dataset.dcRawFallback; sync(); });
    });

    const form = root.closest('form');
    if (form) form.addEventListener('submit', function (e) {
      if (root.dataset.dcRawFallback) {
        // mantener valor original si no tocaron nada
        const d = getData();
        const touched = d.tipo || d.via || d.placa || d.final || d.complemento || d.barrio || d.letra || d.bis || d.cuadrante || d.letraPlaca;
        if (!touched) { finalInput.value = root.dataset.dcRawFallback; clearErrors(); return; }
      }
      sync();
      if (!validate()) { e.preventDefault(); e.stopPropagation(); const first = root.querySelector('.is-invalid'); if (first) first.focus(); }
    });
  }

  function init() { document.querySelectorAll('.direccion-colombia').forEach(initOne); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
  window.DireccionColombia = { init, parse: parseDireccion, build: buildDireccion };
})();
