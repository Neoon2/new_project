
  // profile.js
  document.addEventListener('DOMContentLoaded', function () {
    // Dropdown logic
    const settingsButton = document.getElementById('settings-button');
    const settingsDropdown = document.getElementById('settings-dropdown');

    // Toggle dropdown on button click
    settingsButton.addEventListener('click', function (e) {
      e.stopPropagation();
      settingsDropdown.classList.toggle('hidden');
    });

    // Close dropdown if clicked outside
    document.addEventListener('click', function (e) {
      if (!settingsDropdown.classList.contains('hidden')) {
        if (!settingsDropdown.contains(e.target) && !settingsButton.contains(e.target)) {
          settingsDropdown.classList.add('hidden');
        }
      }
    });

    // Optional: Close dropdown on Escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        settingsDropdown.classList.add('hidden');
      }
    });
  });
