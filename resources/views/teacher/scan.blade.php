<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan Attendance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-4">
                        <label for="subject" class="block text-sm font-medium text-gray-700">Select Subject</label>
                        <select id="subject" name="subject_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="reader" width="600px"></div>
                    <div id="result" class="mt-4 font-bold text-lg text-green-600"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        const html5QrCode = new Html5Qrcode("reader");
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        
        const onScanSuccess = (decodedText, decodedResult) => {
            // Handle the scanned code as you like, for example:
            console.log(`Code matched = ${decodedText}`, decodedResult);
            
            // Send to server
            const subjectId = document.getElementById('subject').value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('{{ route("teacher.attendance.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    student_id: decodedText,
                    subject_id: subjectId
                })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').innerText = data.message;
                // Optional: Pause scanning or give visual feedback
                // html5QrCode.pause(); 
                // setTimeout(() => html5QrCode.resume(), 2000);
            })
            .catch((error) => {
                console.error('Error:', error);
                document.getElementById('result').innerText = 'Error recording attendance.';
                document.getElementById('result').className = 'mt-4 font-bold text-lg text-red-600';
            });
        };

        const onScanFailure = (error) => {
            // handle scan failure, usually better to ignore and keep scanning.
            // for example:
            // console.warn(`Code scan error = ${error}`);
        };

        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess, onScanFailure);
    </script>
</x-app-layout>
