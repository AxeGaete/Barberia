document.addEventListener('DOMContentLoaded', () => {
    const servicioSelect = document.getElementById('servicio_id');
    const barberoSelect = document.getElementById('barbero_id');
    const fechaInput = document.getElementById('fecha');
    const contenedorHorarios = document.getElementById('contenedorHorarios');
    const horaInput = document.getElementById('horaSeleccionada');
    const formReserva = document.getElementById('formReserva');

    const resServicio = document.getElementById('resumenServicio');
    const resDuracion = document.getElementById('resumenDuracion');
    const resBarbero = document.getElementById('resumenBarbero');
    const resFecha = document.getElementById('resumenFecha');
    const resHora = document.getElementById('resumenHora');
    const resPrecio = document.getElementById('resumenPrecio');

    if (!barberoSelect || !fechaInput) return;

    function actualizarResumen() {
        const optServ = servicioSelect.options[servicioSelect.selectedIndex];
        if (optServ && optServ.value) {
            resServicio.textContent = optServ.dataset.nombre;
            resDuracion.textContent = `${optServ.dataset.duracion} min`;
            resPrecio.textContent = `$${optServ.dataset.precio}`;
        } else {
            resServicio.textContent = 'Sin seleccionar';
            resDuracion.textContent = '-';
            resPrecio.textContent = '$0';
        }

        const optBarb = barberoSelect.options[barberoSelect.selectedIndex];
        resBarbero.textContent = (optBarb && optBarb.value) ? optBarb.dataset.nombre : 'Sin seleccionar';

        if (fechaInput.value) {
            const [y, m, d] = fechaInput.value.split('-');
            resFecha.textContent = `${d}/${m}/${y}`;
        }

        resHora.textContent = horaInput.value ? `${horaInput.value} hs` : 'A definir';
    }

    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.service-card').forEach(c => c.classList.remove('active-card'));
            card.classList.add('active-card');
            servicioSelect.value = card.dataset.servicioId;
            actualizarResumen();
            document.getElementById('reservar').scrollIntoView({ behavior: 'smooth' });
        });
    });

    document.querySelectorAll('.barber-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.barber-card').forEach(c => c.classList.remove('active-card'));
            card.classList.add('active-card');
            barberoSelect.value = card.dataset.barberoId;
            actualizarResumen();
            cargarHorarios();
            document.getElementById('reservar').scrollIntoView({ behavior: 'smooth' });
        });
    });

    async function cargarHorarios() {
        const barberoId = barberoSelect.value;
        const fecha = fechaInput.value;
        horaInput.value = '';
        actualizarResumen();

        if (!barberoId || !fecha) {
            contenedorHorarios.innerHTML = '<p class="text-muted"><i class="fa-solid fa-hand-pointer"></i> Seleccioná un barbero para ver los horarios libres.</p>';
            return;
        }

        contenedorHorarios.innerHTML = '<p class="text-muted"><i class="fa-solid fa-spinner fa-spin"></i> Consultando agenda en tiempo real...</p>';

        try {
            const response = await fetch(`${BASE_URL}turno/disponibilidad?barbero_id=${barberoId}&fecha=${fecha}`);
            const data = await response.json();

            contenedorHorarios.innerHTML = '';

            data.horarios.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'slot-btn';
                btn.textContent = item.hora;
                btn.disabled = !item.disponible;

                if (item.disponible) {
                    btn.addEventListener('click', () => {
                        document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
                        btn.classList.add('selected');
                        horaInput.value = item.hora;
                        actualizarResumen();
                    });
                }

                contenedorHorarios.appendChild(btn);
            });
        } catch (error) {
            contenedorHorarios.innerHTML = '<p class="text-muted">Error al consultar los horarios disponibles.</p>';
        }
    }

    servicioSelect.addEventListener('change', actualizarResumen);
    barberoSelect.addEventListener('change', () => {
        actualizarResumen();
        cargarHorarios();
    });
    fechaInput.addEventListener('change', () => {
        actualizarResumen();
        cargarHorarios();
    });

    formReserva.addEventListener('submit', (e) => {
        if (!horaInput.value) {
            e.preventDefault();
            alert('Por favor, seleccioná un horario disponible antes de confirmar.');
        }
    });
});
