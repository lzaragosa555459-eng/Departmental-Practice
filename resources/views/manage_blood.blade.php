<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between item-center">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Blood Donations') }}
        </h2>          
            <button 
                onclick="document.getElementById('modal').classList.remove('hidden')"
                class="bg-blue-500 text-white px-4 py-2 rounded">
                    + Add donation record
            </button>          
        </div>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-center">
                            <thead class="bg-blue-500 text-left">
                                <th class="hidden">ID</th>
                                <th class="py-4 px-2">Name</th>
                                <th class="py-4 px-2">Blood type</th>
                                <th class="py-4 px-2">quantity</th>
                                <th class="py-4 px-2">status</th>
                                <th class="py-4 px-2">donation date</th>
                                <th class="py-4 px-2">Actions</th>
                            </thead>
                            <tbody>
                                @foreach($bloodDonation as $bloodDonate)
                                <tr class="text-left">
                                    <td class="hidden">{{ $bloodDonate->id }}</td>
                                    <td class="py-4 px-2">{{ $bloodDonate->donor_name }}</td>
                                    <td class="py-4 px-2">{{ $bloodDonate->blood_type }}</td>
                                    <td class="py-4 px-2">{{ $bloodDonate->quantity }}</td>
                                    <td class="py-4 px-2">{{ $bloodDonate->status }}</td>
                                    <td class="py-4 px-2">{{ $bloodDonate->donation_date }}</td>  
                                    <td>
                                        <button 
                                            onclick="openEditModal(
                                                '{{ $bloodDonate->id }}',
                                                '{{ $bloodDonate->donor_name }}',
                                                '{{ $bloodDonate->blood_type }}',
                                                '{{ $bloodDonate->quantity }}',
                                                '{{ $bloodDonate->status }}',
                                                '{{ $bloodDonate->donation_date }}'
                                            )"
                                            class="text-blue-500 underline">
                                            Edit
                                        </button>
                                        <form action="{{ route('destroy', $bloodDonate->id) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="text-red-500 underline">Delete</button>
                                        </form>
                                    
                                    </td>                              
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
    
    <div class="bg-white p-6 rounded-lg shadow-lg w-1/3">

        <h2 class="text-xl font-bold mb-4">Add blood donation records</h2>

        <form  id="bloodForm" action="{{ route('add') }}" method="post">
            @csrf
                <input type="hidden" id="blood_id">
                <input type="hidden" name="_method" id="method" value="POST">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" placeholder="Enter name" class="w-full">
                <label for="blood_type">Blood type</label>
                <select name="blood_type" id="blood_type" class="w-full">
                    <option value="" selected disabled>Select blood type</option>
                    <option value="O+">O+</option>
                </select>
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" placeholder="Enter number of bags" class="w-full">
                <label for="status">Status</label>
                <select name="status" id="status" class="w-full">
                    <option value="" selected disabled>Select status</option>
                    <option value="available">available</option>
                </select>
                <label for="date">Donation date</label>
                <input type="date" name="date" id="date" placeholder="Enter donation date" class="w-full">
                <div class="flex justify-between item-right">
                    <button  class="bg-blue-500 text-white px-4 py-2 rounded">
                        Save
                    </button>                    
                </div>
        </form>
                     <button 
                        onclick="document.getElementById('modal').classList.add('hidden')"
                        class="underline">
                        Close
                    </button> 


    </div>
</div>
<script>
function openEditModal(id, name, blood_type, quantity, status, date) {

    document.getElementById('modal').classList.remove('hidden');

    // fill inputs
    document.getElementById('name').value = name;
    document.getElementById('blood_type').value = blood_type;
    document.getElementById('quantity').value = quantity;
    document.getElementById('status').value = status;
    document.getElementById('date').value = date;

    // change form to update mode
    document.getElementById('bloodForm').action = '/blood/' + id;

    // change method to PUT
    document.getElementById('method').value = 'PUT';
}
</script>
</x-app-layout>
