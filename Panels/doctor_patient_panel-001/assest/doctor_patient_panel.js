
// ----------submitVitals
document.addEventListener('DOMContentLoaded', () => {
  // attach handlers
  const presForm1 = document.getElementById('vitalsForm');

  if (presForm1) presForm1.addEventListener('submit', submitVitals);
});

async function submitVitals(event1) {
  event1.preventDefault();

  try {
    const response = await fetch('./backend_Php/D_P_P_Process.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'createVitals',
        bp1: document.getElementById('bp').value,
        hr1: document.getElementById('hr').value,
        temp1: document.getElementById('temp').value
      })
    });

    // Convert to text first, then optionally parse JSON
    const raw = await response.text();
    console.log("🧾 Raw Response:", raw);

    // Try parsing JSON (may fail if PHP sends HTML or error)
    try {
      const data = JSON.parse(raw);
      console.log("✅ Parsed JSON:", data);
    } catch (parseError) {
      console.error("❌ JSON Parse Error:", parseError.message);
      console.error("⚠️ Raw Output (not JSON):", raw);
    }

  } catch (networkError) {
    console.error("🌐 Network Error:", networkError.message);
  }
}

// function submitVitals(submitVitalsevent) {
//   // Get the task name from the input field
//   // console.log("Action testing");
//   submitVitalsevent.preventDefault();
//   var bp = document.getElementById('bp').value;
//   var hr = document.getElementById('hr').value;
//   var temp = document.getElementById('temp').value;
//   console.log("tmp Values", temp)
//   // If the input is empty, do nothing
//   if (bp.trim() === '' || hr.trim() === '' || temp.trim() === '') {
//     return;
//   }
//   // Send the task to the server using fetch
//   fetch('./backend_Php/D_P_P_Process.php', {
//     method: 'POST',
//     headers: {
//       'Content-Type': 'application/json' // We're sending JSON
//     },
//     body: JSON.stringify({
//       action: 'createVitals',
//       bp1: bp,
//       hr1: hr,
//       temp1: temp,
//     })
//   })
//   .then(function(response) {
//     console.log("response for then", response);
//     // return response.json(); // Convert response to JSON
//     return response.text(); // Convert response to JSON
//   })
//   .then(function(data) {
//     // console.log("Php Task Message Reply", data);
//     // Clear the input field
//     // document.getElementById('medName').value = '';
//     // document.getElementById('dosage').value = '';
//     // document.getElementById('frequency').value = '';
//     // document.getElementById('duration').value = '';
//     // Reload the task list
//     getTasks();
//   })
//   .catch(function(error) {
//     console.error('Error sending prescription:', error);
//   });
//   closeModal();
// }


// -----------Diagnosis Module
document.addEventListener('DOMContentLoaded', () => {
  // attach handlers
  const presForm = document.getElementById('diagnosisForm');

  if (presForm) presForm.addEventListener('submit', createDiagnosis);
})
function createDiagnosis(event) {
  event.preventDefault(); // ✅ Prevent form refresh

  // ✅ Correct DOM selectors (using IDs)
  var diagnosisInput = document.getElementById('diagnosisInput').value.trim();
  var testAttachment = document.getElementById('testAttachment').files[0];
  var diagnosticNotes = document.getElementById('diagnosticNotes').value.trim();

  // ✅ Validate inputs
  if (!diagnosisInput || !testAttachment || !diagnosticNotes) {
    alert("Please fill all fields before submitting.");
    return;
  }

  // ✅ Prepare FormData
  const formData = new FormData();
  formData.append('action', 'create');
  formData.append('Diagnosis_title', diagnosisInput); // match PHP variable names
  formData.append('image', testAttachment);
  formData.append('Diagnostics', diagnosticNotes);

  // ✅ Send AJAX request
  fetch('./backend_Php/upload.php', {
    method: 'POST',
    body: formData,
  })
    .then(response => {
      if (!response.ok) throw new Error("Network response was not OK");
      return response.json();
    })
    .then(data => {
      // alert(data.message || "Upload completed.");

      // ✅ Clear fields
      document.getElementById('diagnosisInput').value = '';
      document.getElementById('testAttachment').files[0] = '';
      document.getElementById('diagnosticNotes').value = '';
    })
    .catch(error => {
      console.error('Error sending diagnosis:', error);
      alert("Something went wrong while uploading.");
    });
    return false;
}


// ----------prescription
document.addEventListener('DOMContentLoaded', () => {
  // attach handlers
  const presForm = document.getElementById('prescriptionForm');

  if (presForm) presForm.addEventListener('submit', createTask);
});
function createTask(e) {
  // Get the task name from the input field
  // console.log("Action testing");
  e.preventDefault();
  var medName = document.getElementById('medName').value;
  var dosage = document.getElementById('dosage').value;
  var frequency = document.getElementById('frequency').value;
  var duration = document.getElementById('duration').value;
  // If the input is empty, do nothing
  if (medName.trim() === '' || dosage.trim() === '' || frequency.trim() === '' || duration.trim() === '') {
    return;
  }
  // Send the task to the server using fetch
  fetch('./backend_Php/D_P_P_Process.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json' // We're sending JSON
    },
    body: JSON.stringify({
      action: 'create',
      medName1: medName,
      dosage1: dosage,
      frequency1: frequency,
      duration1: duration
    })
  })
  .then(function(response) {
    // console.log("response for then", response);
    return response.json(); // Convert response to JSON
    // return response.text(); // Convert response to JSON
  })
  .then(function(data) {
    // console.log("Php Task Message Reply", data);
    // Clear the input field
    // document.getElementById('taskInput').value = '';
    // document.getElementById('medName').value = '';
    // document.getElementById('dosage').value = '';
    // document.getElementById('frequency').value = '';
    // document.getElementById('duration').value = '';
    // Reload the task list
    getTasks();
  })
  .catch(function(error) {
    console.error('Error sending prescription:', error);
  });
  closeModal();
}


//-----------///------------------------////

// Modal Functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // Report Preview
        function previewReport(fileName) {
            document.getElementById('previewContent').innerHTML = `<p>Previewing: ${fileName}</p><p>Mock content for ${fileName} would be embedded here (e.g., iframe for PDF or img for image).</p>`;
            openModal('previewModal');
        }

        // Mark Reviewed
        function markReviewed(event) {
            if (event) event.stopPropagation();
            alert('Report marked as reviewed! (Mock - Would update backend)');
        }
        function markReviewedFromModal() {
            alert('Report marked as reviewed! (Mock)');
            closeModal('reviewModal');
        }

        // Form Submissions with Validation
        function submitUpdate(event) {
            event.preventDefault();
            const notes = document.getElementById('clinicalNotes').value;
            const progress = document.getElementById('progress').value;
            if (!notes || !progress) {
                alert('Please fill all fields.');
                return;
            }
            alert(`Update saved: Notes - ${notes}, Progress - ${progress} (Mock)`);
            closeModal('updateModal');
            document.getElementById('updateForm').reset();
        }

        // function submitVitals(event) {
        //     event.preventDefault();
        //     const bp = document.getElementById('bp').value;
        //     const hr = document.getElementById('hr').value;
        //     const temp = document.getElementById('temp').value;
        //     if (!bp || !hr || !temp) {
        //         alert('Please fill all fields.');
        //         return;
        //     }
        //     alert(`Vitals updated: BP ${bp}, HR ${hr}, Temp ${temp} (Mock)`);
        //     closeModal('vitalsModal');
        //     document.getElementById('vitalsForm').reset();
        // }

        function submitDiagnosis(event) {
            event.preventDefault();
            const diagnosis = document.getElementById('diagnosisInput').value;
            const notes = document.getElementById('diagnosticNotes').value;
            const file = document.getElementById('testAttachment').files[0];
            if (!diagnosis || !notes) {
                alert('Diagnosis and notes are required.');
                return;
            }
            let msg = `Diagnosis saved: ${diagnosis}`;
            if (file) msg += `, Attached: ${file.name}`;
            msg += `, Notes: ${notes} (Mock)`;
            alert(msg);
                        document.getElementById('diagnosisForm').reset();
        }

        function submitPrescription(event) {
            event.preventDefault();
            const medName = document.getElementById('medName').value;
            const dosage = document.getElementById('dosage').value;
            const frequency = document.getElementById('frequency').value;
            const duration = document.getElementById('duration').value;
            const digitalSend = document.getElementById('digitalSend').checked;

            if (!medName || !dosage || !frequency || !duration) {
                alert('Please fill all fields.');
                return;
            }

            alert(`Prescription Saved: ${medName}, ${dosage}, ${frequency}, ${duration}, Send Digitally: ${digitalSend} (Mock)`);
            closeModal('prescriptionModal');
            document.getElementById('prescriptionForm').reset();
        }

        function discontinuePrescription() {
            if (confirm('Are you sure you want to discontinue the prescription?')) {
                alert('Prescription discontinued (Mock)');
            }
        }