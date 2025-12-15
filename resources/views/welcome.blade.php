<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking API Tester</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

<header class="bg-blue-600 text-white py-6 shadow-md">
    <h1 class="text-3xl md:text-4xl font-bold text-center">Booking REST API Tester</h1>
    <p class="text-center mt-2 text-sm md:text-base text-blue-200">Test your API endpoints quickly in JSON or XML</p>
</header>

<main class="flex-1 p-6 max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- POST -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
        <h2 class="font-semibold text-xl mb-4 border-b pb-2">POST /api/bookings</h2>
        <input id="postName" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Customer Name">
        <input id="postDate" type="date" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <input id="postAddress" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Address">
        <input id="postLocation" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Location">
        <select id="postStatus" class="border rounded-md p-3 w-full mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="pending" selected>Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <div class="flex gap-3 flex-wrap mb-4">
            <button onclick="postBooking('json')" class="btn bg-blue-600 hover:bg-blue-700">Send JSON</button>
            <button onclick="postBooking('xml')" class="btn bg-green-600 hover:bg-green-700">Send XML</button>
        </div>
        <pre id="postResult" class="result"></pre>
    </div>

    <!-- GET ALL -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
        <h2 class="font-semibold text-xl mb-4 border-b pb-2">GET /api/bookings</h2>
        <div class="flex gap-3 flex-wrap mb-4">
            <button onclick="getAll('json')" class="btn bg-blue-600 hover:bg-blue-700">JSON</button>
            <button onclick="getAll('xml')" class="btn bg-green-600 hover:bg-green-700">XML</button>
        </div>
        <pre id="getAllResult" class="result"></pre>
    </div>

    <!-- GET BY ID -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
        <h2 class="font-semibold text-xl mb-4 border-b pb-2">GET /api/bookings/{id}</h2>
        <input id="getId" class="border rounded-md p-3 w-full mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Booking ID">
        <div class="flex gap-3 flex-wrap mb-4">
            <button onclick="getById('json')" class="btn bg-blue-600 hover:bg-blue-700">JSON</button>
            <button onclick="getById('xml')" class="btn bg-green-600 hover:bg-green-700">XML</button>
        </div>
        <pre id="getByIdResult" class="result"></pre>
    </div>

    <!-- PUT -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
        <h2 class="font-semibold text-xl mb-4 border-b pb-2">PUT /api/bookings/{id}</h2>
        <input id="putId" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Booking ID">
        <input id="putName" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Customer Name">
        <input id="putAddress" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Address">
        <input id="putLocation" class="border rounded-md p-3 w-full mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Location">
        <select id="putStatus" class="border rounded-md p-3 w-full mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="pending" selected>Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <div class="flex gap-3 flex-wrap mb-4">
            <button onclick="putBooking('json')" class="btn bg-blue-600 hover:bg-blue-700">JSON</button>
            <button onclick="putBooking('xml')" class="btn bg-green-600 hover:bg-green-700">XML</button>
        </div>
        <pre id="putResult" class="result"></pre>
    </div>

    <!-- DELETE -->
    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow md:col-span-2">
        <h2 class="font-semibold text-xl mb-4 border-b pb-2">DELETE /api/bookings/{id}</h2>
        <input id="deleteId" class="border rounded-md p-3 w-full mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Booking ID">
        <div class="flex gap-3 flex-wrap mb-4">
            <button onclick="deleteBooking('json')" class="btn bg-blue-600 hover:bg-blue-700">JSON</button>
            <button onclick="deleteBooking('xml')" class="btn bg-green-600 hover:bg-green-700">XML</button>
        </div>
        <pre id="deleteResult" class="result"></pre>
    </div>

</main>

<script>
const headers = type => ({
    'Accept': type === 'xml' ? 'application/xml' : 'application/json',
    'Content-Type': 'application/json'
});

function formatXml(xml) {
    let formatted = '', indent = '', tab = '  ';
    xml.replace(/>\s*</g, '><').split(/></).forEach((node, index, arr) => {
        if(node.match(/^\/\w/)) indent = indent.substring(tab.length);
        formatted += indent + '<'+node+(index<arr.length-1?'>':'')+'\n';
        if(node.match(/^<?\w[^>]*[^\/]$/)) indent += tab;
    });
    return formatted.trim();
}

function show(el, data, type, isError=false, status=null) {
    const box = document.getElementById(el);
    box.classList.add('terminal');

    if(isError) {
        let text = status ? `Error ${status}: ${data}` : `Error: ${data}`;
        box.textContent = type==='xml' ? `<error>${text}</error>` : JSON.stringify({ error: text }, null, 2);
        box.style.color = 'red';
    } else {
        box.style.color = '#22c55e';
        box.textContent = type==='xml'?formatXml(data):JSON.stringify(data,null,2);
    }
}

async function apiFetch(url, options, resultEl, type) {
    try {
        const res = await fetch(url, options);
        let data;
        if(type==='xml') data = await res.text();
        else data = await res.json();

        if(!res.ok) {
            const errorMessage = data?.message || res.statusText || 'Unknown error';
            show(resultEl, errorMessage, type, true, res.status);
        } else {
            show(resultEl, data, type);
        }
    } catch (err) {
        show(resultEl, err.message || 'Network error', type, true);
    }
}

// Endpoints
function getAll(type){ apiFetch('/api/bookings', { headers: headers(type) }, 'getAllResult', type); }

function getById(type){ 
    const id = getId.value;
    if(!id) return show('getByIdResult', 'Booking ID is required', type, true);
    apiFetch(`/api/bookings/${id}`, { headers: headers(type) }, 'getByIdResult', type);
}

function postBooking(type){ 
    const name = postName.value;
    const date = postDate.value;
    const address = postAddress.value;
    const location = postLocation.value;
    const status = postStatus.value || 'pending';

    if(!name || !date || !address || !location) return show('postResult', 'All fields are required', type, true);

    apiFetch('/api/bookings', {
        method:'POST',
        headers: headers(type),
        body: JSON.stringify({ customer_name:name, booking_date:date, address, location, status })
    }, 'postResult', type);
}

function putBooking(type){ 
    const id = putId.value;
    const name = putName.value;
    const address = putAddress.value;
    const location = putLocation.value;
    const status = putStatus.value || 'pending';

    if(!id || !name || !address || !location) return show('putResult', 'All fields are required', type, true);

    apiFetch(`/api/bookings/${id}`, {
        method:'PUT',
        headers: headers(type),
        body: JSON.stringify({ customer_name:name, address, location, status })
    }, 'putResult', type);
}

function deleteBooking(type){ 
    const id = deleteId.value;
    if(!id) return show('deleteResult', 'Booking ID is required', type, true);
    apiFetch(`/api/bookings/${id}`, { method:'DELETE', headers:headers(type) }, 'deleteResult', type);
}
</script>

<style>
.btn { @apply text-white font-semibold py-2 px-4 rounded-lg transition-all duration-200; min-width: 120px; text-center; }
.result { @apply bg-gray-900 p-4 rounded-lg text-sm overflow-auto h-44 break-words; white-space: pre-wrap; word-wrap: break-word; }
.terminal { font-family: monospace; }
</style>

</body>
</html>
