 // File Upload Handling
 document.addEventListener('DOMContentLoaded', () => {
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const filePreview = document.getElementById('filePreview');
        const uploadBtn = document.getElementById('uploadBtn');

        let selectedFiles = [];

        // Drag and Drop Events
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            handleFiles(files);
        });

        // File Input Change
        fileInput.addEventListener('change', (e) => {
            handleFiles(e.target.files);
        });

        function handleFiles(files) {
            selectedFiles = [...selectedFiles, ...Array.from(files)];
            displayPreview();
            uploadBtn.classList.remove('d-none');
        }

        function displayPreview() {
            filePreview.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'mb-2 p-2 border rounded';
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewDiv.innerHTML = `
                            <img src="${e.target.result}" class="file-preview" alt="Preview">
                            <p class="small text-muted mb-0">${file.name} (${(file.size / 1024).toFixed(2)} KB)</p>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewDiv.innerHTML = `
                        <p class="small"><strong>${file.name}</strong> - ${(file.size / 1024).toFixed(2)} KB</p>
                        <small class="text-muted">Preview not available for this file type.</small>
                    `;
                }
                filePreview.appendChild(previewDiv);
            });
        }

        function uploadFiles() {
            if (selectedFiles.length === 0) return;
            // Simulate upload - In real app, send to server via FormData
            alert(`Uploading ${selectedFiles.length} file(s)... Success! (Simulated)`);
            selectedFiles = [];
            filePreview.innerHTML = '';
            uploadBtn.classList.add('d-none');
            // Reset input
            fileInput.value = '';
        }

        // Click to select files
        uploadArea.addEventListener('click', () => fileInput.click());

            // Expose function to global scope (for onclick)
    window.uploadFiles = uploadFiles;
});
