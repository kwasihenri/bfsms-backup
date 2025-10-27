<?php
//changed file name to card gen
//verify logged in with sessions and role

//verify school's subscription where neccessary
//just for testing:

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Report Card</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div id="report-card" class="report-card">
        <header>
            <img src="" alt="School Logo" id="school-logo" />
            <h1 id="school-name">School Name</h1>
            <h2>Student Report Card</h2>
        </header>

        <div class="student-info">
            <div>
                <p><strong>Name:</strong> <span id="student-name"></span></p>
                <p><strong>Roll No:</strong> <span id="student-roll"></span></p>
                <p><strong>Year:</strong> <span id="student-year"></span></p>
                <p><strong>Teacher:</strong> <span id="student-teacher"></span></p>
                <p><strong>Next Term Begins:</strong> <span id="next-term"></span></p>
            </div>
            <div>
                <p><strong>Class:</strong> <span id="student-class"></span></p>

                <p><strong>Term:</strong> <span id="student-term"></span></p>

                <p><strong>Date:</strong> <span id="student-date"></span></p>

                <p>
                    <strong>Class Position:</strong> <span id="student-position"></span> /
                    <span id="num-students"></span>
                </p>
            </div>
            <div><div class="student-photo" id="student-photo"></div>
        </div>
</div>
        <h2 class="section-title">Academic Performance</h2>
        <table class='notranslate'
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Class Work (50)</th>
                    <th>Exam Score (50)</th>
                    <th>Total (100)</th>
                    <th>Grade</th>
                    <th>Position</th>
                </tr>
            </thead>
            <tbody id="marks-table"></tbody>
        </table>

        <p>
            <strong>Total Score:</strong> <span id="total-score"></span> /
            <span id="total-out"></span>
        </p>

        <h2 class="section-title">Attendance & Remarks</h2>
        <div class="remarks">
            <p><strong>Term Attendance:</strong> <span id="attendance"></span></p>
            <p>
                <strong>Interests & Hobbies:</strong> <span id="interests"></span>
            </p>
            <p>
                <strong>Teacher's Remarks:</strong> <span id="teacher-remarks"></span>
            </p>
            <p>
                <strong>Principal's Remarks:</strong>
                <span id="principal-remarks"></span>
            </p>
        </div>

        <h2 class="section-title">Grade Interpretation</h2>
        <table class="grades-key">
            <thead></thead>
            <tbody id="grade-interpretation"></tbody>
        </table>
        <div class="footer-note">
            From BrightFutureSMS — powered by Blazone | brightfuturesms.com | info@brightfuturesms.com
        </div>
    </div>

    <div id="controls" style="margin-top:16px; display:flex; gap:8px; flex-wrap:wrap;">
        <button class="rc-btn rc-btn--print print-btn" title="Print this report card" onclick="window.print()">Print Report Card</button>
        <button id="editToggleBtn" class="rc-btn rc-btn--edit" type="button" title="Enable manual editing of marks and remarks">Enable Editing</button>
        <button id="addSubjectBtn" class="rc-btn rc-btn--add" type="button" title="Add a new subject row">Add Subject</button>
        <button id="saveOverridesBtn" class="rc-btn rc-btn--save" type="button" title="Save manual changes for this report">Save Overrides</button>
        <button id="resetBtn" class="rc-btn rc-btn--reset" type="button" title="Reset the sheet to fetched data">Reset Edits</button>
    </div>

    <script>
        // Parse query params
        const params = new URLSearchParams(window.location.search);
        const sid = params.get('sid');
        const term = params.get('term') || '';
        const year = params.get('year') || new Date().getFullYear();
        const mode = params.get('mode') || 'semi';
        let isEditing = false;

        function gradeFromTotal(total) {
            total = Number(total) || 0;
            if (total >= 91) return 'A+';
            if (total >= 81) return 'A';
            if (total >= 71) return 'B+';
            if (total >= 61) return 'B';
            if (total >= 51) return 'C';
            if (total >= 41) return 'D';
            return 'F';
        }

        function renderSubjects(subjects) {
            let rows = "";
            subjects.forEach((sub) => {
                rows += `<tr>
                      <td data-cell="subject">${sub.subject}</td>
                      <td data-cell="classwork">${sub.classwork}</td>
                      <td data-cell="exam">${sub.exam}</td>
                      <td data-cell="total">${sub.total}</td>
                      <td data-cell="grade">${sub.grade}</td>
                      <td data-cell="position">${sub.position}</td>
                  </tr>`;
            });
            document.getElementById("marks-table").innerHTML = rows;
        }

        function resetEdits() {
            if (window._fetchedData) {
                // restore subjects (including positions)
                renderSubjects(window._fetchedData.subjects || []);
                // restore totals
                document.getElementById("total-score").textContent = window._fetchedData.totals?.score ?? 0;
                document.getElementById("total-out").textContent = window._fetchedData.totals?.out_of ?? 0;
                // restore remarks
                if (window._fetchedData.remarks) {
                    document.getElementById("interests").textContent = window._fetchedData.remarks.interests || '';
                    document.getElementById("teacher-remarks").textContent = window._fetchedData.remarks.teacher || '';
                    document.getElementById("principal-remarks").textContent = window._fetchedData.remarks.principal || '';
                }
                // turn off editing
                setEditing(false);
                // ensure any computed totals are in sync
                recalcAll();
            }
        }

        function recalcAll() {
            let overall = 0;
            let count = 0;
            document.querySelectorAll('#marks-table tr').forEach(tr => {
                const cwEl = tr.querySelector('[data-cell="classwork"]');
                const exEl = tr.querySelector('[data-cell="exam"]');
                const totEl = tr.querySelector('[data-cell="total"]');
                const grdEl = tr.querySelector('[data-cell="grade"]');
                if (!cwEl || !exEl || !totEl || !grdEl) return;
                const cw = Number((cwEl.textContent || '').trim()) || 0;
                const ex = Number((exEl.textContent || '').trim()) || 0;
                let tot = cw + ex;
                if (tot > 100) tot = 100;
                totEl.textContent = String(tot);
                grdEl.textContent = gradeFromTotal(tot);
                overall += tot;
                count++;
            });
            document.getElementById('total-score').textContent = overall;
            document.getElementById('total-out').textContent = (count * 100);
        }

        // Prevent newlines (Enter key) and strip line breaks on paste while editing
        function handleKeyDownNoEnter(e){
            if (e.key === 'Enter') {
                e.preventDefault();
                return false;
            }
        }

        function handlePasteStripNewlines(e){
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const singleLine = text.replace(/[\r\n]+/g, ' ');
            document.execCommand('insertText', false, singleLine);
        }

        function getEditableElements(){
            return document.querySelectorAll('[data-cell="classwork"], [data-cell="exam"], [data-cell="subject"], #interests, #teacher-remarks, #principal-remarks, #next-term');
        }

        function toggleGuards(on){
            const nodes = getEditableElements();
            nodes.forEach(el => {
                if (on){
                    el.addEventListener('keydown', handleKeyDownNoEnter);
                    el.addEventListener('paste', handlePasteStripNewlines);
                } else {
                    el.removeEventListener('keydown', handleKeyDownNoEnter);
                    el.removeEventListener('paste', handlePasteStripNewlines);
                }
            });
        }

        function handleMarksInput(){
            recalcAll();
        }

        function setEditing(on) {
            isEditing = on;
            const editBtn = document.getElementById('editToggleBtn');
            editBtn.textContent = on ? 'Disable Editing' : 'Enable Editing';
            editBtn.title = on ? 'Disable manual editing' : 'Enable manual editing of marks and remarks';
            // Toggle contenteditable for marks and remarks
            document.querySelectorAll('[data-cell="classwork"], [data-cell="exam"], [data-cell="subject"]').forEach(el => {
                el.contentEditable = on;
                el.style.outline = on ? '1px dashed #888' : 'none';
            });
            document.querySelectorAll('#interests, #teacher-remarks, #principal-remarks, #next-term').forEach(el => {
                el.contentEditable = on;
                el.style.outline = on ? '1px dashed #888' : 'none';
            });
            // Attach/detach input recalculation and newline/paste guards
            const markCells = document.querySelectorAll('[data-cell="classwork"], [data-cell="exam"]');
            if (on) {
                markCells.forEach(el => {
                    el.addEventListener('input', handleMarksInput);
                });
                toggleGuards(true);
            } else {
                markCells.forEach(el => {
                    el.removeEventListener('input', handleMarksInput);
                });
                toggleGuards(false);
            }
        }

        function addSubjectRow() {
            const tr = document.createElement('tr');
            tr.innerHTML = `
          <td data-cell="subject">New Subject</td>
          <td data-cell="classwork">0</td>
          <td data-cell="exam">0</td>
          <td data-cell="total">0</td>
          <td data-cell="grade"></td>
          <td data-cell="position">-</td>
        `;
            document.getElementById('marks-table').appendChild(tr);
            if (isEditing) {
                setEditing(true);
            } // reapply contenteditable
            recalcAll();
        }

        function collectPayload() {
            // subjects
            const subjects = [];
            document.querySelectorAll('#marks-table tr').forEach(tr => {
                const subj = (tr.querySelector('[data-cell="subject"]')?.textContent || '').trim();
                const cw = Number((tr.querySelector('[data-cell="classwork"]')?.textContent || '').trim()) || 0;
                const ex = Number((tr.querySelector('[data-cell="exam"]')?.textContent || '').trim()) || 0;
                const tot = Number((tr.querySelector('[data-cell="total"]')?.textContent || '').trim()) || 0;
                const grd = (tr.querySelector('[data-cell="grade"]')?.textContent || '').trim();
                const pos = (tr.querySelector('[data-cell="position"]')?.textContent || '').trim();
                subjects.push({
                    subject: subj,
                    classwork: cw,
                    exam: ex,
                    total: tot,
                    grade: grd,
                    position: pos
                });
            });
            // remarks
            const remarks = {
                interests: (document.getElementById('interests')?.textContent || '').trim(),
                teacher: (document.getElementById('teacher-remarks')?.textContent || '').trim(),
                principal: (document.getElementById('principal-remarks')?.textContent || '').trim()
            };
            return {
                sid,
                term,
                year,
                subjects,
                remarks
            };
        }

        function saveOverrides() {
            const payload = collectPayload();
            fetch('save_overrides.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(j => {
                    if (j && j.success) {
                        alert('Overrides saved.');
                    } else {
                        alert('Failed to save overrides');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error saving overrides');
                });
        }

        if (!sid) {
            document.getElementById('report-card').innerHTML = '<p>Please provide a student id (sid). <a href="index.php">Go back</a></p>';
        } else {
            const url = `backend.php?sid=${encodeURIComponent(sid)}&term=${encodeURIComponent(term)}&year=${encodeURIComponent(year)}&mode=${encodeURIComponent(mode)}`;
            fetch(url)
                .then((res) => res.json())
                .then((data) => {
                    // store fetched data for reset
                    window._fetchedData = data;
                    // Header
                    document.getElementById("school-name").textContent = data.school;
                    document.getElementById("school-logo").src = "../../schoolUploads/" + data.logo;
                    // Set CSS watermark if logo exists
                    if (data.logo && data.logo.length > 0) {
                        const rc = document.getElementById('report-card');
                        const url = `url("../../schoolUploads/${data.logo}")`;
                        rc.style.setProperty('--watermark-url', url);
                    }

                    // Student Info
                    let s = data.student;
                    document.getElementById("student-name").textContent = s.name;
                    document.getElementById("student-class").textContent = s.class;
                    document.getElementById("student-roll").textContent = s.roll;
                    document.getElementById("student-term").textContent = s.term;
                    document.getElementById("student-year").textContent = s.year;
                    document.getElementById("student-teacher").textContent = s.teacher;
                    document.getElementById("student-position").textContent = s.position;
                    document.getElementById("num-students").textContent = s.num_students;
                    document.getElementById("student-date").textContent = s.date;
                    document.getElementById("next-term").textContent = s.next_term;
                    // Set dynamic page title: "<Name> <Class> <Term> Report <Year>"
                    (function(){
                        const titleName = (s.name || '').toString().trim();
                        const titleClass = (s.class || '').toString().trim();
                        const titleTerm = (s.term || term || '').toString().trim();
                        const titleYear = (s.year || year || '').toString().trim();
                        if (titleName) {
                            const parts = [titleName];
                            if (titleClass) parts.push(titleClass);
                            if (titleTerm) parts.push(titleTerm);
                            parts.push('Report');
                            if (titleYear) parts.push(titleYear);
                            document.title = parts.join(' ');
                        }
                    })();
                    // Student photo if available
                    const photoWrap = document.getElementById('student-photo');
                    photoWrap.innerHTML = '';
                    if (s.photo && s.photo.length > 0) {
                        const img = document.createElement('img');
                        img.alt = 'Student Photo';
                        img.src = `../../studentUploads/${s.photo}`;
                        photoWrap.appendChild(img);
                    }

                    // Subjects Table
                    renderSubjects(data.subjects || []);

                    // Totals
                    document.getElementById("total-score").textContent =
                        data.totals.score;
                    document.getElementById("total-out").textContent = data.totals.out_of;

                    // Attendance & Remarks
                    document.getElementById("attendance").textContent =
                        data.attendance.present + " / " + data.attendance.total;
                    document.getElementById("interests").textContent =
                        data.remarks.interests;
                    document.getElementById("teacher-remarks").textContent =
                        data.remarks.teacher;
                    document.getElementById("principal-remarks").textContent =
                        data.remarks.principal;

                    // Grade Interpretation (2 rows: ranges on first row, grades on second)
                    const ranges = data.grades.map(g => g.range);
                    const grades = data.grades.map(g => g.grade);
                    const row1 = [`<td class="label small-txt">Range</td>`, ...ranges.map(r => `<td class="small-txt">${r}</td>`)].join("");
                    const row2 = [`<td class="label small-txt">Grade</td>`, ...grades.map(gr => `<td class="small-txt">${gr}</td>`)].join("");
                    document.getElementById("grade-interpretation").innerHTML = `<tr>${row1}</tr><tr>${row2}</tr>`;
                    // Enable editing if mode=manual
                    if (mode === 'manual') {
                        setEditing(true);
                    }
                    document.getElementById('editToggleBtn').addEventListener('click', () => setEditing(!isEditing));
                    document.getElementById('addSubjectBtn').addEventListener('click', addSubjectRow);
                    document.getElementById('saveOverridesBtn').addEventListener('click', saveOverrides);
                    document.getElementById('resetBtn').addEventListener('click', resetEdits);
                    // Initial recalc to ensure totals are consistent after any edits
                    recalcAll();
                })
                .catch((err) => {
                    alert("Failed to load student data.");
                    console.error(err);
                });
        }
    </script>
</body>

</html>