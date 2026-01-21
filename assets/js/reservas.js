document.addEventListener('DOMContentLoaded', () => {

    // Elementos principales
    const mesasCont = document.querySelector('#mesas');
    const tramosCont = document.querySelector('#tramos');
    const mesaHidden = document.querySelector('#mesa_id');
    const tramoHidden = document.querySelector('#tramo_id');
    const btnReservar = document.querySelector('#btnReservar');
    const fechaInput = document.querySelector('#fecha');

    // Seguridad: si no estamos en la vista, no hacemos nada
    if (!fechaInput) return;

    // Inicializar calendario Fomantic (requiere jQuery SOLO aquí)
    $('#calendar').calendar({
        type: 'date',
        formatter: {
            date: (date) => {
                if (!date) return '';
                return date.toISOString().split('T')[0]; // YYYY-MM-DD
            }
        },
        onChange: (date, text) => {
            cargarMesas(text); // ahora solo cargamos mesas
        }
    });

    // Desactivar botón reservar al inicio
    btnReservar.classList.add('disabled');
    btnReservar.disabled = true;

    // -----------------------------
    // Cargar mesas por fecha
    // -----------------------------
    async function cargarMesas(fecha) {
        const url = `${BASE_URL}/Api/disponibilidad?fecha=${fecha}`;

        let res;
        try {
            res = await fetch(url);
        } catch (err) {
            console.error("Error de red", err);
            return;
        }

        if (!res.ok) {
            console.error("Error HTTP", res.status);
            return;
        }

        let data;
        try {
            data = await res.json();
        } catch (err) {
            console.error("Respuesta no es JSON válido");
            return;
        }

        // Reset selección
        mesaHidden.value = '';
        tramoHidden.value = '';
        btnReservar.classList.add('disabled');
        btnReservar.disabled = true;

        renderMesas(data.mesas);
        renderTramos([]); // vaciar tramos hasta elegir mesa
    }

    // -----------------------------
    // Cargar tramos por fecha + mesa
    // -----------------------------
    async function cargarTramos(fecha, mesaId) {
        const url = `${BASE_URL}/Api/disponibilidad?fecha=${fecha}&mesa_id=${mesaId}`;

        let res;
        try {
            res = await fetch(url);
        } catch (err) {
            console.error("Error de red", err);
            return;
        }

        if (!res.ok) {
            console.error("Error HTTP", res.status);
            return;
        }

        let data;
        try {
            data = await res.json();
        } catch (err) {
            console.error("Respuesta no es JSON válido");
            return;
        }

        renderTramos(data.tramos);
    }

    // -----------------------------
    // Renderizar mesas
    // -----------------------------
    function renderMesas(mesas) {
        mesasCont.innerHTML = '';

        mesas.forEach(m => {
            const btn = document.createElement('button');
            btn.type = 'button'; // evitar submit
            btn.className = `ui button ${m.disponible ? '' : 'disabled'}`;
            btn.textContent = `Mesa ${m.numero} (${m.plazas})`;

            if (m.disponible) {
                btn.addEventListener('click', () => {
                    mesasCont.querySelectorAll('.button').forEach(b => b.classList.remove('teal'));
                    btn.classList.add('teal');
                    mesaHidden.value = m.id;

                    // cargar tramos dependientes de mesa
                    cargarTramos(fechaInput.value, m.id);
                });
            }

            mesasCont.appendChild(btn);
        });
    }

    // -----------------------------
    // Renderizar tramos
    // -----------------------------
    function renderTramos(tramos) {
        tramosCont.innerHTML = '';

        tramos.forEach(t => {
            const btn = document.createElement('button');
            btn.type = 'button'; // evitar submit
            btn.className = `ui button ${t.disponible ? '' : 'disabled'}`;
            btn.textContent = t.nombre;

            if (t.disponible) {
                btn.addEventListener('click', () => {
                    tramosCont.querySelectorAll('.button').forEach(b => b.classList.remove('teal'));
                    btn.classList.add('teal');
                    tramoHidden.value = t.id;

                    activarBotonReservar();
                });
            }

            tramosCont.appendChild(btn);
        });
    }

    // -----------------------------
    // Activar botón reservar
    // -----------------------------
    function activarBotonReservar() {
        if (mesaHidden.value && tramoHidden.value) {
            btnReservar.classList.remove('disabled');
            btnReservar.disabled = false;
        }
    }

});
