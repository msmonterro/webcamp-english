import Swal from 'sweetalert2';

(function() {
    let selectedEvents = [];

    const summary = document.querySelector('#registration-summary');
    if (summary) {
        const eventButtons = document.querySelectorAll('.event__add');
        eventButtons.forEach(button => button.addEventListener('click', selectEvent));

        const registrationForm = document.querySelector('#registration');
        registrationForm.addEventListener('submit', submitForm);

        displayEvents();

        function selectEvent({ target }) {
            if (selectedEvents.length < 5) {
                // Disable the selected button
                target.disabled = true;
                selectedEvents = [
                    ...selectedEvents,
                    {
                        id: target.dataset.id,
                        title: target.parentElement.querySelector('.event__name').textContent.trim()
                    }
                ];

                displayEvents();
            } else {
                Swal.fire({
                    title: 'Error',
                    text: 'Maximum 5 events per registration',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }

        function displayEvents() {
            clearEvents();

            if (selectedEvents.length > 0) {
                selectedEvents.forEach(event => {
                    const eventDiv = document.createElement('DIV');
                    eventDiv.classList.add('registration__event');

                    const title = document.createElement('H3');
                    title.classList.add('registration__name');
                    title.textContent = event.title;

                    const deleteButton = document.createElement('BUTTON');
                    deleteButton.classList.add('registration__delete');
                    deleteButton.innerHTML = `<i class="fa-solid fa-trash"></i>`;
                    deleteButton.onclick = function () {
                        removeEvent(event.id);
                    };

                    eventDiv.appendChild(title);
                    eventDiv.appendChild(deleteButton);
                    summary.appendChild(eventDiv);
                });
            } else {
                const noEventMsg = document.createElement('P');
                noEventMsg.textContent = 'No events selected. Add up to 5 events from the left side.';
                noEventMsg.classList.add('registration__text');
                summary.appendChild(noEventMsg);
            }
        }

        function removeEvent(id) {
            selectedEvents = selectedEvents.filter(event => event.id !== id);
            const addButton = document.querySelector(`[data-id="${id}"]`);
            addButton.disabled = false;
            displayEvents();
        }

        function clearEvents() {
            while (summary.firstChild) {
                summary.removeChild(summary.firstChild);
            }
        }

        async function submitForm(e) {
            e.preventDefault();

            const giftId = document.querySelector('#gift').value;
            const eventIds = selectedEvents.map(event => event.id);

            if (eventIds.length === 0 || giftId === '') {
                Swal.fire({
                    title: 'Error',
                    text: 'Please select at least one event and a gift',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            const formData = new FormData();
            formData.append('events', eventIds);
            formData.append('gift_id', giftId);

            const url = '/complete-registration/conferences';
            const response = await fetch(url, {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.resultado) {
                Swal.fire(
                    'Successful Registration',
                    'Your conferences have been saved and your registration is complete. We look forward to seeing you at DevWebCamp!',
                    'success'
                ).then(() => (location.href = `/ticket?id=${result.token}`));
            } else {
                Swal.fire({
                    title: 'Error',
                    text: 'Something went wrong',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(() => location.reload());
            }
        }
    }
})();
