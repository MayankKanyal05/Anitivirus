// Main JavaScript for Lost & Found Management System

// Tab switching functionality
function showTab(tabName) {
    // Hide all forms
    const forms = document.querySelectorAll('.auth-form');
    forms.forEach(form => form.classList.remove('active'));
    
    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    // Show selected form and activate corresponding tab
    document.getElementById(tabName + '-form').classList.add('active');
    event.target.classList.add('active');
}

// Dashboard navigation
function showSection(sectionName) {
    // Hide all sections
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => section.classList.remove('active'));
    
    // Remove active class from all nav links
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => link.classList.remove('active'));
    
    // Show selected section and activate corresponding nav link
    document.getElementById(sectionName).classList.add('active');
    event.target.classList.add('active');
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#dc3545';
            isValid = false;
        } else {
            input.style.borderColor = '#e1e5e9';
        }
    });
    
    return isValid;
}

// Show message
function showMessage(message, type = 'info') {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    messageDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
        ${message}
    `;
    
    // Insert message at the top of the content
    const content = document.querySelector('.content');
    if (content) {
        content.insertBefore(messageDiv, content.firstChild);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            messageDiv.remove();
        }, 5000);
    }
}

// File upload preview
function previewImage(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}

// Search functionality
function searchItems() {
    const searchTerm = document.getElementById('searchInput').value.trim();
    if (!searchTerm) {
        showMessage('Please enter a search term', 'error');
        return;
    }
    
    // Show loading
    const searchBtn = document.querySelector('.search-box button');
    const originalText = searchBtn.innerHTML;
    searchBtn.innerHTML = '<div class="loading"></div>';
    searchBtn.disabled = true;
    
    // Perform search via AJAX
    fetch('api/search.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `search_term=${encodeURIComponent(searchTerm)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displaySearchResults(data.results);
        } else {
            showMessage(data.message || 'Search failed', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Search failed. Please try again.', 'error');
    })
    .finally(() => {
        // Reset button
        searchBtn.innerHTML = originalText;
        searchBtn.disabled = false;
    });
}

// Display search results
function displaySearchResults(results) {
    const resultsContainer = document.getElementById('searchResults');
    if (!resultsContainer) return;
    
    if (results.length === 0) {
        resultsContainer.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>No items found</h3>
                <p>Try different search terms or check back later.</p>
            </div>
        `;
        return;
    }
    
    let html = '<div class="search-results">';
    results.forEach(item => {
        const itemType = item.item_type === 'lost' ? 'Lost' : 'Found';
        const itemDate = item.item_type === 'lost' ? item.date : item.date;
        const statusClass = item.status.toLowerCase();
        
        html += `
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title">${item.item_name}</h5>
                        <span class="badge badge-${statusClass}">${itemType} - ${item.status}</span>
                    </div>
                    
                    ${item.image_path ? `<img src="${item.image_path}" class="card-image" alt="${item.item_name}">` : ''}
                    
                    <div class="item-details">
                        <div class="detail-item">
                            <i class="fas fa-tag"></i>
                            <strong>Category:</strong> ${item.category || 'Not specified'}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <strong>Location:</strong> ${item.location || 'Not specified'}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Date:</strong> ${itemDate}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-user"></i>
                            <strong>Reported by:</strong> ${item.user_name}
                        </div>
                    </div>
                    
                    ${item.description ? `<p class="mt-3"><strong>Description:</strong> ${item.description}</p>` : ''}
                </div>
            </div>
        `;
    });
    html += '</div>';
    
    resultsContainer.innerHTML = html;
}

// Load items dynamically
function loadItems(type, status = 'Approved') {
    const container = document.getElementById(type + 'Items');
    if (!container) return;
    
    // Show loading
    container.innerHTML = '<div class="text-center"><div class="loading"></div><p>Loading items...</p></div>';
    
    fetch(`api/get_items.php?type=${type}&status=${status}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayItems(data.items, container, type);
        } else {
            container.innerHTML = `<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><h3>Error loading items</h3><p>${data.message}</p></div>`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        container.innerHTML = '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><h3>Error loading items</h3><p>Please try again later.</p></div>';
    });
}

// Display items in container
function displayItems(items, container, type) {
    if (items.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-${type === 'lost' ? 'search' : 'hand-holding'}"></i>
                <h3>No ${type} items found</h3>
                <p>${type === 'lost' ? 'No lost items have been reported yet.' : 'No found items have been reported yet.'}</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    items.forEach(item => {
        const itemDate = type === 'lost' ? item.date_lost : item.date_found;
        const statusClass = item.status.toLowerCase();
        
        html += `
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title">${item.item_name}</h5>
                        <span class="badge badge-${statusClass}">${item.status}</span>
                    </div>
                    
                    ${item.image_path ? `<img src="${item.image_path}" class="card-image" alt="${item.item_name}">` : ''}
                    
                    <div class="item-details">
                        <div class="detail-item">
                            <i class="fas fa-tag"></i>
                            <strong>Category:</strong> ${item.category || 'Not specified'}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <strong>Location:</strong> ${item.location || 'Not specified'}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <strong>Date:</strong> ${itemDate}
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-user"></i>
                            <strong>Reported by:</strong> ${item.user_name}
                        </div>
                    </div>
                    
                    ${item.description ? `<p class="mt-3"><strong>Description:</strong> ${item.description}</p>` : ''}
                    
                    ${item.status === 'Pending' ? `
                        <div class="action-buttons">
                            <button class="btn btn-success btn-sm" onclick="approveItem('${type}', ${item.id})">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="rejectItem('${type}', ${item.id})">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// Approve item
function approveItem(type, itemId) {
    if (!confirm(`Are you sure you want to approve this ${type} item?`)) return;
    
    fetch('api/admin_actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=approve&type=${type}&id=${itemId}`
    })
    .then(response => response.json())
    .then(data => {
        showMessage(data.message, data.success ? 'success' : 'error');
        if (data.success) {
            loadItems(type, 'Pending');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Action failed. Please try again.', 'error');
    });
}

// Reject item
function rejectItem(type, itemId) {
    if (!confirm(`Are you sure you want to reject this ${type} item?`)) return;
    
    fetch('api/admin_actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=reject&type=${type}&id=${itemId}`
    })
    .then(response => response.json())
    .then(data => {
        showMessage(data.message, data.success ? 'success' : 'error');
        if (data.success) {
            loadItems(type, 'Pending');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Action failed. Please try again.', 'error');
    });
}

// Run matching algorithm
function runMatching() {
    if (!confirm('This will run the matching algorithm to find potential matches between lost and found items. Continue?')) return;
    
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<div class="loading"></div> Running...';
    btn.disabled = true;
    
    fetch('api/admin_actions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=match'
    })
    .then(response => response.json())
    .then(data => {
        showMessage(data.message, data.success ? 'success' : 'error');
        if (data.success && data.matches) {
            showMessage(`Found ${data.matches.length} potential matches!`, 'success');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Matching failed. Please try again.', 'error');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

// Load statistics
function loadStatistics() {
    fetch('api/get_statistics.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayStatistics(data.stats);
        } else {
            showMessage('Failed to load statistics', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('Failed to load statistics', 'error');
    });
}

// Display statistics
function displayStatistics(stats) {
    const container = document.getElementById('statistics');
    if (!container) return;
    
    container.innerHTML = `
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">${stats.total_lost}</div>
                <div class="stat-label">Total Lost Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">${stats.total_found}</div>
                <div class="stat-label">Total Found Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">${stats.pending_lost}</div>
                <div class="stat-label">Pending Lost Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">${stats.pending_found}</div>
                <div class="stat-label">Pending Found Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">${stats.approved_lost}</div>
                <div class="stat-label">Approved Lost Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">${stats.approved_found}</div>
                <div class="stat-label">Approved Found Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">${stats.total_matches}</div>
                <div class="stat-label">Total Matches</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">${stats.recent_lost + stats.recent_found}</div>
                <div class="stat-label">Recent Reports (7 days)</div>
            </div>
        </div>
    `;
}

// Initialize dashboard
function initDashboard() {
    // Load initial data
    if (document.getElementById('lostItems')) {
        loadItems('lost');
    }
    if (document.getElementById('foundItems')) {
        loadItems('found');
    }
    if (document.getElementById('statistics')) {
        loadStatistics();
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize dashboard if we're on a dashboard page
    if (document.querySelector('.dashboard')) {
        initDashboard();
    }
    
    // Add form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this.id)) {
                e.preventDefault();
                showMessage('Please fill in all required fields', 'error');
            }
        });
    });
    
    // Add file upload preview
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.getAttribute('data-preview');
            if (previewId) {
                previewImage(this, previewId);
            }
        });
    });
});