/**
 * Custom Select Component
 * Manages the open/close state and option selection for .at-select elements.
 */

export function initCustomSelects() {
  const customSelects = document.querySelectorAll('.at-select');

  if (customSelects.length === 0) return;

  customSelects.forEach(select => {
    const trigger = select.querySelector('.at-select__trigger');
    const options = select.querySelectorAll('.at-select__option');
    const triggerText = trigger.querySelector('span');

    // Toggle dropdown
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      
      // Close all other selects first
      customSelects.forEach(otherSelect => {
        if (otherSelect !== select) {
          otherSelect.classList.remove('is-open');
        }
      });

      select.classList.toggle('is-open');
    });

    // Handle option selection
    options.forEach(option => {
      option.addEventListener('click', (e) => {
        e.stopPropagation();
        
        const value = option.getAttribute('data-value');
        const label = option.innerText;

        // Update trigger text
        triggerText.innerText = label;

        // Update selected state
        options.forEach(opt => opt.classList.remove('selected'));
        option.classList.add('selected');

        // Close dropdown
        select.classList.remove('is-open');

        // Trigger custom event for external logic (like filtering)
        const event = new CustomEvent('at-select-change', {
          detail: { value, label }
        });
        select.dispatchEvent(event);
      });
    });
  });

  // Close when clicking outside
  document.addEventListener('click', () => {
    customSelects.forEach(select => {
      select.classList.remove('is-open');
    });
  });
}
