// Supabase Configuration
const SUPABASE_URL = 'https://kqfreqzkpsasdouotepr.supabase.co';
const SUPABASE_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImtxZnJlcXprcHNhc2RvdW90ZXByIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjEzNjEwMzUsImV4cCI6MjA3NjkzNzAzNX0.uhvE_ABQDoV0tKjuUlbHmNZ5cUX23ZwtoozClrsqQ9g';

// Initialize Supabase Client
const supabase = supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

// Toast Notifications
function showToast(message, type = 'success') {
    const toastId = 'toast-' + Date.now();
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    const icon = type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ';
    
    const toast = document.createElement('div');
    toast.id = toastId;
    toast.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 z-50 animate-pulse`;
    toast.innerHTML = `<span>${icon}</span><span>${message}</span>`;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        const el = document.getElementById(toastId);
        if (el) el.remove();
    }, 3000);
}

// Confirmation Dialog
function showConfirm(message, onConfirm, onCancel = null) {
    const confirmId = 'confirm-' + Date.now();
    const overlay = document.createElement('div');
    overlay.id = confirmId;
    overlay.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    overlay.innerHTML = `
        <div class="bg-white rounded-lg shadow-xl p-6 max-w-sm">
            <p class="text-gray-800 mb-6">${message}</p>
            <div class="flex gap-3">
                <button onclick="document.getElementById('${confirmId}').remove(); (${onCancel})()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 font-bold py-2 rounded-lg transition">
                    Batal
                </button>
                <button onclick="document.getElementById('${confirmId}').remove(); (${onConfirm})()" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded-lg transition">
                    Hapus
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(overlay);
}

// Search/Filter Table
function filterTable(tableId, searchValue) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    const searchLower = searchValue.toLowerCase();
    let visibleCount = 0;
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchLower)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    if (visibleCount === 0) {
        const tbody = table.querySelector('tbody');
        tbody.innerHTML = '<tr><td colspan="100" class="px-6 py-8 text-center text-gray-500">Tidak ada data yang cocok</td></tr>';
    }
}

// Sort Table
function sortTable(tableId, columnIndex, isNumeric = false) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aVal = a.cells[columnIndex].textContent.trim();
        const bVal = b.cells[columnIndex].textContent.trim();
        
        if (isNumeric) {
            return parseFloat(aVal) - parseFloat(bVal);
        }
        return aVal.localeCompare(bVal);
    });
    
    rows.forEach(row => tbody.appendChild(row));
}

// Export to CSV
function exportToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = Array.from(cols).map(col => {
            let text = col.textContent.trim();
            text = text.replace(/"/g, '""');
            return `"${text}"`;
        });
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.click();
    window.URL.revokeObjectURL(url);
    
    showToast('✓ File CSV berhasil didownload!', 'success');
}

// Format Currency
function formatCurrency(value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(value);
}

// Format Date
function formatDate(dateStr) {
    const date = new Date(dateStr + 'T00:00:00');
    return date.toLocaleDateString('id-ID', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Validate Input
function validateInput(value, type = 'text', min = null, max = null) {
    if (!value) return { valid: false, message: 'Field tidak boleh kosong' };
    
    if (type === 'number') {
        if (isNaN(value)) return { valid: false, message: 'Harus berupa angka' };
        if (min !== null && value < min) return { valid: false, message: `Minimal ${min}` };
        if (max !== null && value > max) return { valid: false, message: `Maksimal ${max}` };
    }
    
    if (type === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) return { valid: false, message: 'Email tidak valid' };
    }
    
    if (type === 'date') {
        const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
        if (!dateRegex.test(value)) return { valid: false, message: 'Format tanggal tidak valid' };
    }
    
    return { valid: true };
}

// Loading Indicator
function showLoading(show = true) {
    let loader = document.getElementById('global-loader');
    
    if (show) {
        if (!loader) {
            loader = document.createElement('div');
            loader.id = 'global-loader';
            loader.className = 'fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50';
            loader.innerHTML = `
                <div class="bg-white rounded-lg p-6 flex flex-col items-center gap-3">
                    <div class="w-8 h-8 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
                    <p class="text-gray-700 font-semibold">Loading...</p>
                </div>
            `;
            document.body.appendChild(loader);
        }
    } else {
        if (loader) loader.remove();
    }
}

// Empty State
function showEmptyState(containerId, message = 'Belum ada data') {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    container.innerHTML = `
        <div class="flex flex-col items-center justify-center py-12">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">${message}</p>
        </div>
    `;
}

// Session Timeout
function setupSessionTimeout(minutes = 30) {
    let timeout;
    
    function resetTimeout() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            localStorage.removeItem('username');
            localStorage.removeItem('userRole');
            window.location.href = '/login.html';
            showToast('Sesi Anda telah berakhir', 'error');
        }, minutes * 60 * 1000);
    }
    
    document.addEventListener('mousemove', resetTimeout);
    document.addEventListener('keypress', resetTimeout);
    document.addEventListener('click', resetTimeout);
    
    resetTimeout();
}

// Auto load branding on script load
loadAppBranding();

// ======================
// SUPABASE FUNCTIONS
// ======================

// Get All Productions
async function getAllProductions() {
    try {
        const { data, error } = await supabase
            .from('productions')
            .select('*')
            .order('date', { ascending: false });
            
        if (error) throw error;
        return data || [];
    } catch (error) {
        console.error('Error getting productions:', error);
        showToast('Gagal memuat data produksi', 'error');
        return [];
    }
}

// Add New Production
async function addProduction(productionData) {
    try {
        const { data, error } = await supabase
            .from('productions')
            .insert([productionData]);
            
        if (error) throw error;
        showToast('Data produksi berhasil disimpan', 'success');
        return data;
    } catch (error) {
        console.error('Error adding production:', error);
        showToast('Gagal menyimpan data produksi', 'error');
        return null;
    }
}

// Update Production
async function updateProduction(id, updates) {
    try {
        const { data, error } = await supabase
            .from('productions')
            .update(updates)
            .eq('id', id);
            
        if (error) throw error;
        showToast('Data produksi berhasil diperbarui', 'success');
        return data;
    } catch (error) {
        console.error('Error updating production:', error);
        showToast('Gagal memperbarui data produksi', 'error');
        return null;
    }
}

// Delete Production
async function deleteProduction(id) {
    try {
        const { error } = await supabase
            .from('productions')
            .delete()
            .eq('id', id);
            
        if (error) throw error;
        showToast('Data produksi berhasil dihapus', 'success');
        return true;
    } catch (error) {
        console.error('Error deleting production:', error);
        showToast('Gagal menghapus data produksi', 'error');
        return false;
    }
}

// Load App Logo on page load
window.addEventListener('load', loadAppBranding);

// Print Table
function printTable(tableId, title = 'Laporan') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>${title}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1 { text-align: center; color: #333; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                th { background-color: #667eea; color: white; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <h1>${title}</h1>
            <p style="text-align: center; color: #666;">Dicetak pada: ${new Date().toLocaleString('id-ID')}</p>
            ${table.outerHTML}
            <div class="footer">
                <p>© 2025 Egg Farm Management System</p>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

// Data Backup
function backupData() {
    const backup = {
        timestamp: new Date().toISOString(),
        data: {
            productions: localStorage.getItem('eggfarm_productions'),
            sales: localStorage.getItem('eggfarm_sales'),
            ayamMasuk: localStorage.getItem('eggfarm_ayam_masuk'),
            ayamKeluar: localStorage.getItem('eggfarm_ayam_keluar'),
            categories: localStorage.getItem('eggfarm_categories')
        }
    };
    
    const blob = new Blob([JSON.stringify(backup, null, 2)], { type: 'application/json' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `backup_${new Date().toISOString().split('T')[0]}.json`;
    a.click();
    window.URL.revokeObjectURL(url);
    
    showToast('✓ Backup data berhasil dibuat!', 'success');
}

// Data Restore
function restoreData(file) {
    const reader = new FileReader();
    reader.onload = (e) => {
        try {
            const backup = JSON.parse(e.target.result);
            Object.keys(backup.data).forEach(key => {
                const storageKey = 'eggfarm_' + key.replace(/([A-Z])/g, '_$1').toLowerCase().substring(1);
                if (backup.data[key]) {
                    localStorage.setItem(storageKey, backup.data[key]);
                }
            });
            showToast('✓ Data berhasil di-restore!', 'success');
            location.reload();
        } catch (error) {
            showToast('✕ Gagal restore data', 'error');
        }
    };
    reader.readAsText(file);
}

// Load Logo from localStorage
function loadAppLogo() {
    const logo = localStorage.getItem('app_logo');
    const logoElements = document.querySelectorAll('[data-logo-target]');
    
    logoElements.forEach(el => {
        if (logo) {
            el.innerHTML = `<img src="${logo}" class="h-8 w-8 object-contain" style="max-height: 32px;">`;
        } else {
            el.innerHTML = '<i class="fas fa-egg text-2xl"></i>';
        }
    });
}

// Load App Branding
function loadAppBranding() {
    const appName = localStorage.getItem('app_name');
    const primaryColor = localStorage.getItem('app_primary_color');
    const secondaryColor = localStorage.getItem('app_secondary_color');
    
    // Update app name
    if (appName) {
        document.querySelectorAll('[data-app-name]').forEach(el => {
            // Preserve emoji if exists
            const hasEmoji = el.textContent.includes('🐔');
            el.textContent = hasEmoji ? '🐔 ' + appName : appName;
        });
    }
    
    // Update colors
    if (primaryColor && secondaryColor) {
        document.querySelectorAll('.sidebar').forEach(sb => {
            sb.style.background = `linear-gradient(135deg, ${primaryColor} 0%, ${secondaryColor} 100%)`;
        });
    }
    
    loadAppLogo();
}

// Initialize on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(loadAppBranding, 100);
    });
} else {
    setTimeout(loadAppBranding, 100);
}
