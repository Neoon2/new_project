@if(session('success') || session('error') || session('warning') || $errors->any())
<script>
    window.onload = function() {
        let messages = [];
        let isSuccess = false;

        if ("{{ session('success') }}") {
            messages.push({
                type: 'success',
                message: "{{ session('success') }}"
            });
            isSuccess = true;
        } else if ("{{ session('error') }}") {
            messages.push({
                type: 'error',
                message: "{{ session('error') }}"
            });
            isSuccess = false;
        } else if ("{{ session('warning') }}") {
            messages.push({
                type: 'warning',
                message: "{{ session('warning') }}"
            });
            isSuccess = false;
        }

        @foreach($errors->all() as $error)
        messages.push({
            type: 'error',
            message: "{!! addslashes($error) !!}"
        });
        @endforeach

        let previousTop = 0;

        messages.forEach(function(messageData, index) {
            // Create backdrop overlay
            let backdrop = document.createElement('div');
            backdrop.style.position = 'fixed';
            backdrop.style.top = '0';
            backdrop.style.left = '0';
            backdrop.style.width = '100%';
            backdrop.style.height = '100%';
            backdrop.style.backgroundColor = 'rgba(0, 0, 0, 0.4)';
            backdrop.style.zIndex = '9999';
            backdrop.style.opacity = '0';
            backdrop.style.transition = 'opacity 0.2s ease-in-out';
            backdrop.style.backdropFilter = 'blur(2px)';

            // Create alert box
            let alertBox = document.createElement('div');
            alertBox.style.position = 'fixed';
            alertBox.style.top = '50%';
            alertBox.style.left = '50%';
            alertBox.style.transform = 'translate(-50%, -50%) scale(0.8)';
            alertBox.style.width = '400px';
            alertBox.style.maxWidth = '90vw';
            alertBox.style.padding = '20px';
            alertBox.style.zIndex = '10000';
            alertBox.style.border = messageData.type === 'success' ? '3px solid #4CAF50' : 
                                      messageData.type === 'warning' ? '3px solid #ff9800' : '3px solid #f44336';
            alertBox.style.backgroundColor = 'white';
            alertBox.style.boxShadow = '0 8px 32px rgba(0,0,0,0.3)';
            alertBox.style.borderRadius = '12px';
            alertBox.style.display = 'flex';
            alertBox.style.alignItems = 'center';
            alertBox.style.transition = 'all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1)';
            alertBox.style.gap = '15px';
            alertBox.style.opacity = '0';

            // Create icon container
            let iconDiv = document.createElement('div');
            iconDiv.style.display = 'flex';
            iconDiv.style.alignItems = 'center';
            iconDiv.style.justifyContent = 'center';
            iconDiv.style.width = '50px';
            iconDiv.style.height = '50px';
            iconDiv.style.borderRadius = '50%';
            iconDiv.style.backgroundColor = messageData.type === 'success' ? 'rgba(76, 175, 80, 0.15)' : 
                                              messageData.type === 'warning' ? 'rgba(255, 152, 0, 0.15)' : 'rgba(244, 67, 54, 0.15)';
            iconDiv.style.flexShrink = '0';

            // Icon
            let icon = document.createElement('span');
            icon.textContent = messageData.type === 'success' ? '✓' : 
                               messageData.type === 'warning' ? '⚠' : '✕';
            icon.style.color = messageData.type === 'success' ? '#4CAF50' : 
                               messageData.type === 'warning' ? '#ff9800' : '#f44336';
            icon.style.fontSize = '24px';
            icon.style.fontWeight = 'bold';

            iconDiv.appendChild(icon);

            // Create text container
            let textDiv = document.createElement('div');
            textDiv.style.display = 'flex';
            textDiv.style.flexDirection = 'column';
            textDiv.style.flex = '1';

            // Title
            let title = document.createElement('span');
            title.textContent = messageData.type === 'success' ? 'Success!' : 
                                messageData.type === 'warning' ? 'Warning!' : 'Error!';
            title.style.color = '#333';
            title.style.fontWeight = 'bold';
            title.style.fontSize = '18px';
            title.style.marginBottom = '5px';

            // Message
            let messageText = document.createElement('span');
            messageText.textContent = messageData.message;
            messageText.style.color = '#666';
            messageText.style.fontSize = '15px';
            messageText.style.lineHeight = '1.4';

            textDiv.appendChild(title);
            textDiv.appendChild(messageText);

            // Create close button
            let closeBtn = document.createElement('button');
            closeBtn.innerHTML = '×';
            closeBtn.style.position = 'absolute';
            closeBtn.style.top = '10px';
            closeBtn.style.right = '15px';
            closeBtn.style.background = 'none';
            closeBtn.style.border = 'none';
            closeBtn.style.fontSize = '24px';
            closeBtn.style.color = '#999';
            closeBtn.style.cursor = 'pointer';
            closeBtn.style.padding = '0';
            closeBtn.style.width = '30px';
            closeBtn.style.height = '30px';
            closeBtn.style.display = 'flex';
            closeBtn.style.alignItems = 'center';
            closeBtn.style.justifyContent = 'center';
            closeBtn.style.borderRadius = '50%';
            closeBtn.style.transition = 'all 0.2s ease';

            closeBtn.onmouseover = function() {
                this.style.backgroundColor = '#f0f0f0';
                this.style.color = '#333';
            };
            closeBtn.onmouseout = function() {
                this.style.backgroundColor = 'transparent';
                this.style.color = '#999';
            };

            // Assemble alert box
            alertBox.appendChild(iconDiv);
            alertBox.appendChild(textDiv);
            alertBox.appendChild(closeBtn);

            document.body.appendChild(backdrop);
            document.body.appendChild(alertBox);

            // Function to close notification
            function closeNotification() {
                backdrop.style.opacity = '0';
                alertBox.style.opacity = '0';
                alertBox.style.transform = 'translate(-50%, -50%) scale(0.8)';
                setTimeout(() => {
                    if (backdrop.parentNode) backdrop.remove();
                    if (alertBox.parentNode) alertBox.remove();
                    
                    // If this was an error or warning message, reopen the login modal
                    if (messageData.type === 'error' || messageData.type === 'warning') {
                        const loginModal = document.getElementById('loginModal');
                        if (loginModal) {
                            loginModal.classList.add('active');
                        }
                    }
                }, 200);
            }

            // Close button click handler
            closeBtn.onclick = closeNotification;

            // Backdrop click handler
            backdrop.onclick = closeNotification;

            // Prevent closing when clicking on the alert box itself
            alertBox.onclick = function(e) {
                e.stopPropagation();
            };

            // Show animation with delay for multiple messages
            setTimeout(() => {
                backdrop.style.opacity = '1';
                alertBox.style.opacity = '1';
                alertBox.style.transform = 'translate(-50%, -50%) scale(1)';
            }, index * 100 + 50);

            // Auto remove after 4 seconds
            setTimeout(() => {
                closeNotification();
            }, 4000 + (index * 100));
        });
    };
</script>
@endif