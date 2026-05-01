document.addEventListener('DOMContentLoaded', () => {
  const bookingForm = document.querySelector('[data-booking-form]');
  if (!bookingForm) return;

  const carId = bookingForm.dataset.carId;
  const pricePerDay = Number(bookingForm.dataset.pricePerDay || 0);

  const startDateInput = bookingForm.querySelector('input[name="start_date"]');
  const endDateInput = bookingForm.querySelector('input[name="end_date"]');

  const statusEl = document.querySelector('[data-availability-status]');
  const totalEl = document.querySelector('[data-total-price]');
  const submitBtn = bookingForm.querySelector('button[type="submit"]');

  const today = new Date().toISOString().slice(0, 10);

  function setStatus(text, className) {
    statusEl.textContent = text || '';
    statusEl.className = className || '';
  }

  function setTotal(text, className) {
    totalEl.textContent = text || '';
    totalEl.className = className || '';
  }

  function setSubmitEnabled(enabled) {
    if (submitBtn) submitBtn.disabled = !enabled;
  }

  async function refresh() {
    const start = startDateInput.value;
    const end = endDateInput.value;

    setStatus('', '');
    setTotal('', '');
    setSubmitEnabled(false);

    if (!start || !end) return;

    if (start < today) {
      setStatus('Start date cannot be in the past.', 'text-danger small fw-semibold');
      return;
    }

    if (start > end) {
      setStatus('Start date must be before end date.', 'text-danger small fw-semibold');
      return;
    }

    const days = Math.floor((new Date(end) - new Date(start)) / 86400000) + 1;
    const total = (days * pricePerDay).toFixed(2);
    setTotal(`Total: €${total} (${days} day${days !== 1 ? 's' : ''})`, 'text-secondary small');

    try {
      const url = `/api/cars/${carId}/availability?start=${encodeURIComponent(start)}&end=${encodeURIComponent(end)}`;
      const response = await fetch(url);
      const json = await response.json();

      if (json.status !== 'success') {
        setStatus(json.message || 'Could not check availability.', 'text-danger small fw-semibold');
        return;
      }

      if (json.data && json.data.available) {
        setStatus('Available', 'text-success small fw-semibold');
        setSubmitEnabled(true);
      } else {
        setStatus('Not available for these dates', 'text-danger small fw-semibold');
      }
    } catch (e) {
      setStatus('Network error. Try again.', 'text-danger small fw-semibold');
    }
  }

  startDateInput.addEventListener('change', refresh);
  endDateInput.addEventListener('change', refresh);
  refresh();
});