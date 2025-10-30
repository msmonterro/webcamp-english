(function() {
    const hours = document.querySelector('#hours');

    if (hours) {
        const category = document.querySelector('[name="category_id"]');
        const days = document.querySelectorAll('[name="day"]');
        const inputHiddenDay = document.querySelector('[name="day_id"]');
        const inputHiddenTime = document.querySelector('[name="time_id"]');

        category.addEventListener('change', endSearch);
        days.forEach(day => day.addEventListener('change', endSearch));

        let search = {
            category_id: +category.value || '',
            day: +inputHiddenDay.value || ''
        };

        // Si ya hay categoría y día, cargar horas automáticamente
        if (!Object.values(search).includes('')) {
            (async () => {
                await fetchEvents();

                const id = inputHiddenTime.value;

                // Verifica que exista la hora seleccionada
                const selectedTime = document.querySelector(`[data-hour-id="${id}"]`);
                if (selectedTime) {
                    selectedTime.classList.remove('hours__hour--disabled');
                    selectedTime.classList.add('hours__hour--selected');
                    selectedTime.onclick = selectTime;
                }
            })();
        }

        function endSearch(e) {
            search[e.target.name] = e.target.value;

            // Reinicia campos ocultos y selección previa
            inputHiddenTime.value = '';
            inputHiddenDay.value = '';

            const previousSelected = document.querySelector('.hours__hour--selected');
            if (previousSelected) previousSelected.classList.remove('hours__hour--selected');

            if (Object.values(search).includes('')) return;

            fetchEvents();
        }

        async function fetchEvents() {
            const { day, category_id } = search;
            const url = `/api/events?day_id=${day}&category_id=${category_id}`;

            const result = await fetch(url);
            const events = await result.json();
            showAvailableTimes(events);
        }

        function showAvailableTimes(events) {
            // Reinicia todas las horas
            const timeList = document.querySelectorAll('#hours li');
            timeList.forEach(li => li.classList.add('hours__hour--disabled'));

            // Quita listeners anteriores
            const disabledTimes = document.querySelectorAll('.hours__hour--disabled');
            disabledTimes.forEach(time => time.removeEventListener('click', selectTime));

            // Convierte ambos a string para comparar correctamente
            const takenTimes = events.map(event => String(event.time_id));
            const timeArray = Array.from(timeList);

            // Filtra las horas disponibles
            const available = timeArray.filter(li => !takenTimes.includes(String(li.dataset.hourId)));
            available.forEach(li => li.classList.remove('hours__hour--disabled'));

            // Agrega evento de click a las disponibles
            const selectableTimes = document.querySelectorAll('#hours li:not(.hours__hour--disabled)');
            selectableTimes.forEach(time => time.addEventListener('click', selectTime));
        }



        function selectTime(e) {
            const previousSelected = document.querySelector('.hours__hour--selected');
            if (previousSelected) previousSelected.classList.remove('hours__hour--selected');

            e.target.classList.add('hours__hour--selected');

            inputHiddenTime.value = e.target.dataset.hourId;
            inputHiddenDay.value = document.querySelector('[name="day"]:checked').value;
        }
    }
})();
