(function() {

    const tagsInput = document.querySelector('#tags_input');

    if(tagsInput) {

        const tagsContainer = document.querySelector('#tags');
        const hiddenTagsInput = document.querySelector('[name="tags"]');

        let tags = [];

        // Recover from hidden input
        if(hiddenTagsInput.value !== '') {
            tags = hiddenTagsInput.value.split(',');
            renderTags();
        }

        // Listen for input changes
        tagsInput.addEventListener('keypress', saveTag);

        function saveTag(e) {
            if(e.keyCode === 44) { // comma
                if(e.target.value.trim() === '' || e.target.value.length < 1) { 
                    return;
                }
                e.preventDefault();
                tags = [...tags, e.target.value.trim()];
                tagsInput.value = '';
                renderTags();
            }
        }

        function renderTags() {
            tagsContainer.textContent = '';
            tags.forEach(tag => {
                const tagElement = document.createElement('LI');
                tagElement.classList.add('form__tag');
                tagElement.textContent = tag;
                tagElement.ondblclick = removeTag;
                tagsContainer.appendChild(tagElement);
            });
            updateHiddenInput();
        }   

        function removeTag(e) {
            e.target.remove();
            tags = tags.filter(tag => tag !== e.target.textContent);
            updateHiddenInput();
        }

        function updateHiddenInput() {
            hiddenTagsInput.value = tags.toString();
        }
    }

})();
