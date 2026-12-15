document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('agendaForm');
  const locationOptions = Array.from(document.querySelectorAll('input[name="location_type"]'));
  const locationFields = Array.from(document.querySelectorAll('[data-location-fields]'));
  const posterInput = document.getElementById('poster');
  const posterPreview = document.getElementById('posterPreview');
  const speakerList = document.getElementById('speakerList');
  const speakerTemplate = document.getElementById('speakerTemplate');
  const addSpeaker = document.getElementById('addSpeaker');
  const endTime = document.getElementById('jam_selesai');
  const startTime = document.getElementById('jam_mulai');

  const setLocationFields = () => {
    const selected = locationOptions.find(option => option.checked)?.value;
    locationFields.forEach(section => {
      const active = section.dataset.locationFields === selected;
      section.hidden = !active;
      section.querySelectorAll('input, textarea, select').forEach(input => {
        input.disabled = !active;
        input.required = active && input.dataset.required !== 'false';
      });
    });
  };
  locationOptions.forEach(option => option.addEventListener('change', setLocationFields));
  setLocationFields();

  const validateImage = input => {
    const file = input.files?.[0];
    if (!file) {
      input.setCustomValidity('');
      return true;
    }
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
      input.setCustomValidity('Foto harus berformat JPG, PNG, atau WebP.');
    } else if (file.size > 3 * 1024 * 1024) {
      input.setCustomValidity('Ukuran foto maksimal 3 MB.');
    } else {
      input.setCustomValidity('');
    }
    return input.checkValidity();
  };

  const showPreview = (input, image, placeholder) => {
    const file = input.files?.[0];
    if (!file || !validateImage(input)) {
      image.hidden = true;
      image.removeAttribute('src');
      if (placeholder) placeholder.hidden = false;
      return;
    }
    image.src = URL.createObjectURL(file);
    image.hidden = false;
    if (placeholder) placeholder.hidden = true;
  };

  posterInput?.addEventListener('change', () => {
    const placeholder = document.querySelector('[data-poster-placeholder]');
    showPreview(posterInput, posterPreview, placeholder);
    if (!posterInput.checkValidity()) posterInput.reportValidity();
  });

  const updateSpeakerEmptyState = () => {
    const emptyState = speakerList.querySelector('[data-speaker-empty]');
    const hasRows = speakerList.querySelector('[data-speaker-row]') !== null;
    if (emptyState) emptyState.hidden = hasRows;
  };

  addSpeaker?.addEventListener('click', () => {
    speakerList.appendChild(speakerTemplate.content.cloneNode(true));
    updateSpeakerEmptyState();
  });

  speakerList?.addEventListener('click', event => {
    const button = event.target.closest('[data-remove-speaker]');
    if (!button) return;
    button.closest('[data-speaker-row]').remove();
    updateSpeakerEmptyState();
  });

  speakerList?.addEventListener('change', event => {
    const input = event.target.closest('[data-speaker-preview-input]');
    if (!input) return;
    const row = input.closest('[data-speaker-row]');
    showPreview(input, row.querySelector('[data-speaker-preview]'), row.querySelector('[data-speaker-placeholder]'));
    if (!input.checkValidity()) input.reportValidity();
  });

  form?.addEventListener('submit', event => {
    if (startTime.value && endTime.value && endTime.value <= startTime.value) {
      endTime.setCustomValidity('Jam selesai harus lebih akhir daripada jam mulai.');
    } else {
      endTime.setCustomValidity('');
    }

    let invalidSpeaker = null;
    speakerList.querySelectorAll('[data-speaker-row]').forEach(row => {
      const name = row.querySelector('[name="tokoh_nama[]"]');
      const position = row.querySelector('[name="tokoh_jabatan[]"]');
      const photo = row.querySelector('[name="tokoh_foto[]"]');
      const hasDetails = name.value.trim() !== '' || position.value.trim() !== '' || photo.files.length > 0;
      name.required = hasDetails;
      name.setCustomValidity(hasDetails && name.value.trim() === '' ? 'Nama tokoh wajib diisi.' : '');
      if (!name.checkValidity() && !invalidSpeaker) invalidSpeaker = name;
      if (photo.files.length && !validateImage(photo) && !invalidSpeaker) invalidSpeaker = photo;
    });

    if (!form.checkValidity()) {
      event.preventDefault();
      form.reportValidity();
      invalidSpeaker?.focus();
    }
  });
});
