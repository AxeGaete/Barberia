document.addEventListener('DOMContentLoaded', () => {
    // Navegación limpia sin anclas (#) en la barra de direcciones
    document.querySelectorAll('[data-scroll]').forEach(link => {
        link.addEventListener('click', (e) => {
            const targetId = link.dataset.scroll;
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                e.preventDefault();
                targetEl.scrollIntoView({ behavior: 'smooth' });
                if (window.location.hash) {
                    history.replaceState(null, '', window.location.pathname);
                }
            }
        });
    });

    if (window.location.hash) {
        const hashTarget = document.getElementById(window.location.hash.substring(1));
        if (hashTarget) {
            setTimeout(() => hashTarget.scrollIntoView({ behavior: 'smooth' }), 80);
        }
        history.replaceState(null, '', window.location.pathname);
    }

    const barberoSelect = document.getElementById('barbero_id');
    const servicioSelect = document.getElementById('servicio_id');
    const fechaInput = document.getElementById('fecha');
    const contenedorHorarios = document.getElementById('contenedorHorarios');
    const horaInput = document.getElementById('horaSeleccionada');
    const formReserva = document.getElementById('formReserva');

    // Elementos de opción combinada (Color / Permanente + Corte)
    const comboCorteBox = document.getElementById('comboCorteBox');
    const combinarCorteCheck = document.getElementById('combinar_corte');
    const comboCorteFields = document.getElementById('comboCorteFields');
    const corteBarberoSelect = document.getElementById('corte_barbero_id');
    const corteServicioSelect = document.getElementById('corte_servicio_id');
    const comboHorarioInfo = document.getElementById('comboHorarioInfo');

    // Elementos del Ticket Resumen
    const resBarbero = document.getElementById('resumenBarbero');
    const resEspecialidad = document.getElementById('resumenEspecialidad');
    const resServicio = document.getElementById('resumenServicio');
    const resDuracion = document.getElementById('resumenDuracion');
    const resFecha = document.getElementById('resumenFecha');
    const resHora = document.getElementById('resumenHora');
    const resPrecio = document.getElementById('resumenPrecio');
    const avisoSena = document.getElementById('avisoSenaTicket');

    const resComboBlock = document.getElementById('resumenComboBlock');
    const resCorteBarbero = document.getElementById('resumenCorteBarbero');
    const resCorteServicio = document.getElementById('resumenCorteServicio');
    const resCorteHora = document.getElementById('resumenCorteHora');

    const GRILLA_HORARIA = [
        '10:00', '10:30', '11:00', '11:30', '12:00', '12:30',
        '13:00', '13:30', '14:00', '14:30', '15:00', '15:30',
        '16:00', '16:30', '17:00', '17:30', '18:00', '18:30'
    ];

    function sumarMinutos(horaStr, minutos) {
        if (!horaStr) return '';
        const [h, m] = horaStr.split(':').map(Number);
        const total = (h * 60) + m + Number(minutos || 0);
        const nh = Math.floor(total / 60);
        const nm = total % 60;
        return `${String(nh).padStart(2, '0')}:${String(nm).padStart(2, '0')}`;
    }

    function esComboActivo() {
        return barberoSelect && barberoSelect.value === '3' && combinarCorteCheck && combinarCorteCheck.checked;
    }

    document.querySelectorAll('.barber-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.barber-card').forEach(c => c.classList.remove('active-card'));
            card.classList.add('active-card');
            if (barberoSelect) {
                barberoSelect.value = card.dataset.barberoId;
                gestionarVisibilidadCombo();
                cargarServiciosPorBarbero(card.dataset.barberoId);
                cargarHorarios();
            }
            const reservarSection = document.getElementById('reservar');
            if (reservarSection) {
                reservarSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    if (!barberoSelect || !fechaInput) return;

    function gestionarVisibilidadCombo() {
        const esAgustina = barberoSelect.value === '3';
        if (comboCorteBox) {
            comboCorteBox.style.display = esAgustina ? 'block' : 'none';
        }
        if (!esAgustina && combinarCorteCheck) {
            combinarCorteCheck.checked = false;
            if (comboCorteFields) comboCorteFields.style.display = 'none';
            if (corteBarberoSelect) corteBarberoSelect.value = '';
            if (corteServicioSelect) {
                corteServicioSelect.innerHTML = '<option value="">-- Primero elegí el barbero --</option>';
                corteServicioSelect.disabled = true;
            }
        }
        actualizarResumen();
    }

    function actualizarResumen() {
        const optBarb = barberoSelect.options[barberoSelect.selectedIndex];
        if (optBarb && optBarb.value) {
            resBarbero.textContent = optBarb.dataset.nombre;
            resEspecialidad.textContent = optBarb.dataset.especialidad;
        } else {
            resBarbero.textContent = 'Sin seleccionar';
            resEspecialidad.textContent = '-';
        }

        const optServ = servicioSelect.options[servicioSelect.selectedIndex];
        let precioBase = 0;
        let duracionBase = 0;

        if (optServ && optServ.value) {
            precioBase = Number(optServ.dataset.precioRaw || 0);
            duracionBase = Number(optServ.dataset.duracion || 0);
            resServicio.textContent = optServ.dataset.nombre;
            resDuracion.textContent = `${duracionBase} min`;
            avisoSena.style.display = optServ.dataset.requiereSena === '1' ? 'flex' : 'none';
        } else {
            resServicio.textContent = 'Sin seleccionar';
            resDuracion.textContent = '-';
            avisoSena.style.display = 'none';
        }

        if (fechaInput.value) {
            const [y, m, d] = fechaInput.value.split('-');
            resFecha.textContent = `${d}/${m}/${y}`;
        }

        resHora.textContent = horaInput.value ? `${horaInput.value} hs` : 'A definir';

        // Actualizar sección de combo en ticket y pill informativa
        let precioCorte = 0;
        let duracionCorte = 0;

        if (esComboActivo()) {
            resComboBlock.style.display = 'flex';
            const optCorteBarb = corteBarberoSelect.options[corteBarberoSelect.selectedIndex];
            const nombreCorteBarb = (optCorteBarb && optCorteBarb.value) ? optCorteBarb.dataset.nombre : 'Sin seleccionar';
            resCorteBarbero.textContent = nombreCorteBarb;

            const optCorteServ = corteServicioSelect.options[corteServicioSelect.selectedIndex];
            if (optCorteServ && optCorteServ.value) {
                precioCorte = Number(optCorteServ.dataset.precioRaw || 0);
                duracionCorte = Number(optCorteServ.dataset.duracion || 0);
                resCorteServicio.textContent = optCorteServ.dataset.nombre;
            } else {
                resCorteServicio.textContent = 'Sin seleccionar';
            }

            if (horaInput.value && duracionBase > 0) {
                const horaCorteCalc = sumarMinutos(horaInput.value, duracionBase);
                resCorteHora.textContent = `${horaCorteCalc} hs`;
                comboHorarioInfo.innerHTML = `<i class="fa-solid fa-circle-check"></i> <span>Turno de corte con <strong>${nombreCorteBarb}</strong> reservado seguido a las <strong>${horaCorteCalc} hs</strong>.</span>`;
            } else {
                resCorteHora.textContent = 'A definir';
                comboHorarioInfo.innerHTML = `<i class="fa-regular fa-clock"></i> <span>Elegí el barbero, el corte y el horario para calcular la hora seguida.</span>`;
            }
        } else if (resComboBlock) {
            resComboBlock.style.display = 'none';
        }

        const totalPrecio = precioBase + precioCorte;
        const totalDuracion = duracionBase + duracionCorte;

        resPrecio.textContent = `$${totalPrecio.toLocaleString('es-AR')}`;
        if (duracionBase > 0) {
            resDuracion.textContent = duracionCorte > 0
                ? `${totalDuracion} min (${duracionBase} + ${duracionCorte})`
                : `${duracionBase} min`;
        }
    }

    async function cargarServiciosPorBarbero(barberoId) {
        servicioSelect.innerHTML = '<option value="">Cargando servicios...</option>';
        servicioSelect.disabled = true;

        if (!barberoId) {
            servicioSelect.innerHTML = '<option value="">-- Primero elegí un profesional --</option>';
            actualizarResumen();
            return;
        }

        try {
            const response = await fetch(`${BASE_URL}turno/serviciosPorBarbero?barbero_id=${barberoId}`);
            const data = await response.json();

            servicioSelect.innerHTML = '<option value="">-- Elegí un servicio disponible --</option>';
            data.servicios.forEach(s => {
                const precioFormateado = Number(s.precio).toLocaleString('es-AR');
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = `${s.nombre} ($${precioFormateado})`;
                opt.dataset.nombre = s.nombre;
                opt.dataset.precio = precioFormateado;
                opt.dataset.precioRaw = s.precio;
                opt.dataset.duracion = s.duracion_min;
                opt.dataset.requiereSena = s.requiere_sena;
                servicioSelect.appendChild(opt);
            });

            servicioSelect.disabled = false;
            actualizarResumen();
        } catch (error) {
            servicioSelect.innerHTML = '<option value="">Error al cargar servicios</option>';
        }
    }

    async function cargarServiciosCorte(barberoId) {
        corteServicioSelect.innerHTML = '<option value="">Cargando cortes...</option>';
        corteServicioSelect.disabled = true;

        if (!barberoId) {
            corteServicioSelect.innerHTML = '<option value="">-- Primero elegí el barbero --</option>';
            actualizarResumen();
            return;
        }

        try {
            const response = await fetch(`${BASE_URL}turno/serviciosPorBarbero?barbero_id=${barberoId}`);
            const data = await response.json();

            corteServicioSelect.innerHTML = '<option value="">-- Elegí servicio de corte --</option>';
            data.servicios.forEach(s => {
                const precioFormateado = Number(s.precio).toLocaleString('es-AR');
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = `${s.nombre} (+$${precioFormateado})`;
                opt.dataset.nombre = s.nombre;
                opt.dataset.precio = precioFormateado;
                opt.dataset.precioRaw = s.precio;
                opt.dataset.duracion = s.duracion_min;
                corteServicioSelect.appendChild(opt);
            });

            corteServicioSelect.disabled = false;
            actualizarResumen();
        } catch (error) {
            corteServicioSelect.innerHTML = '<option value="">Error al cargar cortes</option>';
        }
    }

    async function cargarHorarios() {
        const barberoId = barberoSelect.value;
        const fecha = fechaInput.value;
        horaInput.value = '';
        actualizarResumen();

        if (!barberoId || !fecha) {
            contenedorHorarios.innerHTML = '<p class="text-muted"><i class="fa-solid fa-hand-pointer"></i> Seleccioná un profesional para ver los horarios libres.</p>';
            return;
        }

        contenedorHorarios.innerHTML = '<p class="text-muted"><i class="fa-solid fa-spinner fa-spin"></i> Consultando agenda de Martes a Sábados...</p>';

        try {
            const response = await fetch(`${BASE_URL}turno/disponibilidad?barbero_id=${barberoId}&fecha=${fecha}`);
            const data = await response.json();

            if (data.cerrado) {
                contenedorHorarios.innerHTML = `<p class="text-muted"><i class="fa-solid fa-circle-exclamation"></i> ${data.mensaje}</p>`;
                return;
            }

            // Si está activo el combo con barbero, consultar también la disponibilidad del barbero elegido
            let mapaBarberoCorte = null;
            if (esComboActivo() && corteBarberoSelect.value) {
                const respCorte = await fetch(`${BASE_URL}turno/disponibilidad?barbero_id=${corteBarberoSelect.value}&fecha=${fecha}`);
                const dataCorte = await respCorte.json();
                if (!dataCorte.cerrado && Array.isArray(dataCorte.horarios)) {
                    mapaBarberoCorte = {};
                    dataCorte.horarios.forEach(h => {
                        mapaBarberoCorte[h.hora] = h.disponible;
                    });
                }
            }

            const optServ = servicioSelect.options[servicioSelect.selectedIndex];
            const duracionColor = (optServ && optServ.value) ? Number(optServ.dataset.duracion || 90) : 90;

            contenedorHorarios.innerHTML = '';

            data.horarios.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'slot-btn';
                btn.textContent = item.hora;

                let disponibleFinal = item.disponible;

                if (disponibleFinal && esComboActivo()) {
                    const horaCorte = sumarMinutos(item.hora, duracionColor);
                    if (!GRILLA_HORARIA.includes(horaCorte)) {
                        disponibleFinal = false;
                        btn.title = 'No queda tiempo suficiente antes del cierre para sumar el corte';
                    } else if (mapaBarberoCorte && mapaBarberoCorte[horaCorte] === false) {
                        disponibleFinal = false;
                        btn.title = `El barbero elegido está ocupado a las ${horaCorte} hs`;
                    }
                }

                btn.disabled = !disponibleFinal;

                if (disponibleFinal) {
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

    barberoSelect.addEventListener('change', () => {
        document.querySelectorAll('.barber-card').forEach(c => {
            c.classList.toggle('active-card', c.dataset.barberoId === barberoSelect.value);
        });
        gestionarVisibilidadCombo();
        cargarServiciosPorBarbero(barberoSelect.value);
        cargarHorarios();
    });

    servicioSelect.addEventListener('change', () => {
        actualizarResumen();
        if (esComboActivo()) {
            cargarHorarios();
        }
    });

    if (combinarCorteCheck) {
        combinarCorteCheck.addEventListener('change', () => {
            comboCorteFields.style.display = combinarCorteCheck.checked ? 'block' : 'none';
            if (!combinarCorteCheck.checked) {
                corteBarberoSelect.value = '';
                corteServicioSelect.innerHTML = '<option value="">-- Primero elegí el barbero --</option>';
                corteServicioSelect.disabled = true;
            }
            actualizarResumen();
            cargarHorarios();
        });
    }

    if (corteBarberoSelect) {
        corteBarberoSelect.addEventListener('change', () => {
            cargarServiciosCorte(corteBarberoSelect.value);
            cargarHorarios();
        });
    }

    if (corteServicioSelect) {
        corteServicioSelect.addEventListener('change', actualizarResumen);
    }

    fechaInput.addEventListener('change', () => {
        actualizarResumen();
        cargarHorarios();
    });

    formReserva.addEventListener('submit', (e) => {
        if (!barberoSelect.value || !servicioSelect.value || !horaInput.value) {
            e.preventDefault();
            alert('Por favor, elegí el profesional, un servicio de su especialidad y un horario disponible antes de confirmar.');
            return;
        }
        if (esComboActivo() && (!corteBarberoSelect.value || !corteServicioSelect.value)) {
            e.preventDefault();
            alert('Elegí con qué barbero querés cortarte después del color/permanente y seleccioná el servicio de corte.');
        }
    });
});
