(function() {
    const speakersInput = document.querySelector('#speakers');

    if (speakersInput) {
        let speakers = [];
        let filteredSpeakers = [];

        const speakersList = document.querySelector('#speaker-list');
        const hiddenSpeakerInput = document.querySelector('[name="speaker_id"]');

        getSpeakers();
        speakersInput.addEventListener('input', searchSpeakers);

        if (hiddenSpeakerInput.value) {
            (async () => {
                const speaker = await getSpeaker(hiddenSpeakerInput.value);
                const { first_name, last_name } = speaker;

                // Insert into the DOM
                const speakerDOM = document.createElement('LI');
                speakerDOM.classList.add('speakers-list__speaker', 'speakers-list__speaker--selected');
                speakerDOM.textContent = `${first_name} ${last_name}`;

                speakersList.appendChild(speakerDOM);
            })();
        }

        async function getSpeakers() {
            const url = `/api/speakers`;
            const response = await fetch(url);
            const result = await response.json();
            formatSpeakers(result);
        }

        async function getSpeaker(id) {
            const url = `/api/speaker?id=${id}`;
            const response = await fetch(url);
            const result = await response.json();
            return result;
        }

        function formatSpeakers(speakersArray = []) {
            speakers = speakersArray.map(speaker => {
                return {
                    name: `${speaker.first_name.trim()} ${speaker.last_name.trim()}`,
                    id: speaker.id
                };
            });
        }

        function searchSpeakers(e) {
            const query = e.target.value;

            if (query.length > 3) {
                const regex = new RegExp(query, "i");
                filteredSpeakers = speakers.filter(speaker => {
                    return speaker.name.toLowerCase().search(regex) !== -1;
                });
            } else {
                filteredSpeakers = [];
            }

            showSpeakers();
        }

        function showSpeakers() {
            while (speakersList.firstChild) {
                speakersList.removeChild(speakersList.firstChild);
            }

            if (filteredSpeakers.length > 0) {
                filteredSpeakers.forEach(speaker => {
                    const speakerLI = document.createElement('LI');
                    speakerLI.classList.add('speakers-list__speaker');
                    speakerLI.textContent = speaker.name;
                    speakerLI.dataset.speakerId = speaker.id;
                    speakerLI.onclick = selectSpeaker;

                    speakersList.appendChild(speakerLI);
                });
            } else {
                const noResults = document.createElement('P');
                noResults.classList.add('speakers-list__no-results');
                noResults.textContent = 'No results for your search';
                speakersList.appendChild(noResults);
            }
        }

        function selectSpeaker(e) {
            const selected = e.target;

            // Remove previous selection
            const previous = document.querySelector('.speakers-list__speaker--selected');
            if (previous) {
                previous.classList.remove('speakers-list__speaker--selected');
            }

            selected.classList.add('speakers-list__speaker--selected');
            hiddenSpeakerInput.value = selected.dataset.speakerId;
        }
    }
})();
