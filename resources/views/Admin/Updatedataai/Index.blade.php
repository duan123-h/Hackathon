@extends('Admin.Layout.Layout')
@section('body')
<div class="container mt-5">
    <div class="card shadow">
      <div class="card-body">
        <h5 class="card-title">Cập nhật dữ liệu cho chat bot</h5>

        <button id="start-btn" class="btn btn-primary mb-3">
          🚀 Bắt đầu cập nhật dữ liệu
        </button>

        <div id="progress-container" class="d-none">
          <div class="progress" style="height: 30px;">
            <div
              id="progress-bar"
              class="progress-bar progress-bar-striped progress-bar-animated"
              role="progressbar"
              style="width: 0%"
              aria-valuenow="0"
              aria-valuemin="0"
              aria-valuemax="100"
            >0%</div>
          </div>
          <p id="done-text" class="mt-2 fw-bold text-success d-none">✅ Đã hoàn tất!</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    let isUpdating = false;

    function handleBeforeUnload(event) {
        if (isUpdating) {
        event.preventDefault();
        event.returnValue = "Dữ liệu đang được cập nhật. Nếu bạn thoát, tiến trình sẽ bị hủy và dữ liệu sẽ không được cập nhật!";
        return event.returnValue;
        }
    }
    document.getElementById('start-btn').addEventListener('click', () => {
        isUpdating = true;
        window.addEventListener("beforeunload", handleBeforeUnload);
      document.getElementById('progress-container').classList.remove('d-none');
      document.getElementById('done-text').classList.add('d-none');
      startProgress();
    });

    async function startProgress() {
        const response = await fetch('http://127.0.0.1:3500/api/ai/updatedata');
        const reader = response.body.getReader();
        const decoder = new TextDecoder('utf-8');
        let partial = '';

        while (true) {
            const { value, done } = await reader.read();
            if (done) {
            showDone();
            break;
            }

            partial += decoder.decode(value, { stream: true });

            const lines = partial.split("\n\n");
            for (let i = 0; i < lines.length - 1; i++) {
            const line = lines[i].trim();
            if (line.startsWith("data:")) {
                const percent = parseFloat(line.replace("data:", "").trim());
               console.log("i= " + i + ": " + percent + '\n');
                if (!isNaN(percent)) {
                updateProgressBar(percent);
                }
            }
            }

            partial = lines[lines.length - 1]; 
        }
        }

    function updateProgressBar(percent) {
      const bar = document.getElementById('progress-bar');
      bar.style.width = percent + '%';
      bar.setAttribute('aria-valuenow', percent);
      bar.textContent = percent.toFixed(1) + '%';
    }

    function showDone() {
      document.getElementById('done-text').classList.remove('d-none');
    }
  </script>
  @stop();