// Use this URL - it already includes the full path to the users endpoint
const API_BASE_URL = 'http://localhost/rest-api-project/api/controllers/UserController.php';

// DOM Elements
const userForm = document.getElementById('userForm');
const usersList = document.getElementById('usersList');
const apiResponse = document.getElementById('apiResponse');
const submitBtn = document.getElementById('submitBtn');
const cancelBtn = document.getElementById('cancelBtn');
const formTitle = document.getElementById('form-title');

let editingUserId = null;

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    console.log('API URL:', API_BASE_URL);
    loadUsers();
    
    userForm.addEventListener('submit', function(e) {
        e.preventDefault();
        if (editingUserId) {
            updateUser();
        } else {
            createUser();
        }
    });
    
    cancelBtn.addEventListener('click', resetForm);
});

// API Functions
async function makeRequest(method, data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
    };
    
    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }
    
    // Build URL - for GET requests with ID, add query parameter
    let url = API_BASE_URL;
    if (method === 'GET' && data && data.id) {
        url += `?id=${data.id}`;
    }
    
    try {
        showResponse(`Sending ${method} request to: ${url}\nData: ${JSON.stringify(data, null, 2)}`);
        
        const response = await fetch(url, options);
        const responseText = await response.text();
        
        console.log('Raw response:', responseText);
        
        // Try to parse as JSON
        let result;
        try {
            result = JSON.parse(responseText);
        } catch (e) {
            showResponse(`JSON Parse Error: ${e.message}\nServer returned: ${responseText.substring(0, 200)}`);
            return null;
        }
        
        showResponse(JSON.stringify(result, null, 2));
        
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }
        
        return result;
    } catch (error) {
        showResponse(`Request Failed: ${error.message}`);
        console.error('API Error:', error);
        return null;
    }
}

// Load all users
async function loadUsers() {
    const result = await makeRequest('GET');
    
    if (result && result.users) {
        displayUsers(result.users);
    } else if (result && result.message) {
        showResponse(result.message);
    }
}

// Create new user
async function createUser() {
    const userData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        status: document.getElementById('status').value
    };
    
    const result = await makeRequest('POST', userData);
    if (result && result.message) {
        resetForm();
        loadUsers();
    }
}

// Update user (PUT)
async function updateUser() {
    const userData = {
        id: editingUserId,
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        status: document.getElementById('status').value
    };
    
    const result = await makeRequest('PUT', userData);
    if (result && result.message) {
        resetForm();
        loadUsers();
    }
}

// Partial update (PATCH)
async function patchUser(userId, field, value) {
    const patchData = {
        id: userId,
        [field]: value
    };
    
    await makeRequest('PATCH', patchData);
    loadUsers();
}

// Delete user
async function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        await makeRequest('DELETE', { id: userId });
        loadUsers();
    }
}

// UI Functions
function displayUsers(users) {
    if (!users || users.length === 0) {
        usersList.innerHTML = '<p>No users found.</p>';
        return;
    }
    
    usersList.innerHTML = users.map(user => `
        <div class="user-item">
            <div class="user-header">
                <span class="user-name">${user.name}</span>
                <span class="user-email">${user.email}</span>
            </div>
            <div class="user-details">
                <div><strong>ID:</strong> ${user.id}</div>
                <div><strong>Phone:</strong> ${user.phone || 'N/A'}</div>
                <div><strong>Status:</strong> 
                    <span class="status-${user.status}">${user.status}</span>
                </div>
                <div><strong>Created:</strong> ${new Date(user.created_at).toLocaleDateString()}</div>
                <div><strong>Updated:</strong> ${new Date(user.updated_at).toLocaleDateString()}</div>
            </div>
            <div class="user-actions">
                <button class="edit-btn" onclick="editUser(${user.id}, '${user.name.replace(/'/g, "\\'")}', '${user.email}', '${user.phone || ''}', '${user.status}')">Edit (PUT)</button>
                <button class="patch-btn" onclick="toggleStatus(${user.id}, '${user.status}')">
                    Toggle Status (PATCH)
                </button>
                <button class="delete-btn" onclick="deleteUser(${user.id})">Delete</button>
            </div>
        </div>
    `).join('');
}

function editUser(userId, name, email, phone, status) {
    editingUserId = userId;
    formTitle.textContent = 'Edit User';
    submitBtn.textContent = 'Update User';
    cancelBtn.style.display = 'inline-block';
    
    // Populate form with user data
    document.getElementById('name').value = name;
    document.getElementById('email').value = email;
    document.getElementById('phone').value = phone;
    document.getElementById('status').value = status;
}

function toggleStatus(userId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    patchUser(userId, 'status', newStatus);
}

function resetForm() {
    userForm.reset();
    editingUserId = null;
    formTitle.textContent = 'Add New User';
    submitBtn.textContent = 'Add User';
    cancelBtn.style.display = 'none';
}

function showResponse(message) {
    apiResponse.textContent = message;
}