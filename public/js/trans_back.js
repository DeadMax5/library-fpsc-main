class TransferBackSystem {
    constructor() {
        this.transferCurrentSelectedIndex = -1;
        this.transferRowCounter = 0;
        this.transferBaseUrl = '';
        this.transferInit();
    }

    transferInit() {
        this.transferAddEventListeners();
        this.transferAddNewRow();
    }

    transferAddEventListeners() {
        document.getElementById('transferAddItemRow_back').addEventListener('click', () => {
            this.transferAddNewRow();
        });

        document.getElementById('transferSaveInvoice_back').addEventListener('click', () => {
            this.transferSaveInvoice();
        });

        const transferDiscountInput = document.querySelector('input[name="transfer_discount"]');
        if (transferDiscountInput) {
            transferDiscountInput.addEventListener('input', () => {
                this.transferCalculateGrandTotal();
            });
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.transfer-back-autocomplete-container')) {
                this.transferHideAllDropdowns();
            }
        });
    }

    transferAddNewRow() {
        const tbody = document.querySelector('#transferItemsTable_back tbody');
        const row = document.createElement('tr');
        row.innerHTML = this.transferGetRowHTML(this.transferRowCounter);
        tbody.appendChild(row);

        this.transferAttachRowEventListeners(row, this.transferRowCounter);
        this.transferRowCounter++;
    }

    transferGetRowHTML(rowId) {
        return `
            <td>
                <div class="transfer-back-autocomplete-container">
                    <input type="text" 
                           class="form-control transfer-back-item-name-input" 
                           placeholder="اسم الصنف" 
                           data-transfer-back-row-id="${rowId}">
                    <input type="hidden"
                           class="transfer-back-item-qr-itemid-input" data-transfer-back-row-id="${rowId}">
                    <div class="transfer-back-autocomplete-dropdown" data-transfer-back-row-id="${rowId}"></div>
                </div>
            </td>
            <td>
                <input type="text" 
                       class="form-control transfer-back-item-category-input" 
                       placeholder="التصنيف" 
                       readonly 
                       data-transfer-back-row-id="${rowId}">
            </td>
            <td>
                <input type="number" 
                       class="form-control transfer-back-item-quantity-input" 
                       placeholder="الكمية" 
                       value="1" 
                       min="1" 
                       step="1" 
                       data-transfer-back-row-id="${rowId}">
            </td>
            <td>
                <input type="number" 
                       class="form-control transfer-back-item-price-input" 
                       placeholder="0.00" 
                       min="0" 
                       step="0.01" 
                       data-transfer-back-row-id="${rowId}">
            </td>
            <td>
                <button type="button" 
                        class="btn btn-outline-danger btn-sm transfer-back-remove-item" 
                        data-transfer-back-row-id="${rowId}">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
    }

    transferAttachRowEventListeners(row, rowId) {
        const nameInput = row.querySelector('.transfer-back-item-name-input');
        const qrItemIdInput = row.querySelector('.transfer-back-item-qr-itemid-input');
        const quantityInput = row.querySelector('.transfer-back-item-quantity-input');
        const priceInput = row.querySelector('.transfer-back-item-price-input');
        const removeButton = row.querySelector('.transfer-back-remove-item');

        nameInput.addEventListener('input', (e) => {
            this.transferHandleItemSearch(e.target, rowId);
        });

        nameInput.addEventListener('keydown', (e) => {
            this.transferHandleKeyNavigation(e, rowId);
        });

        quantityInput.addEventListener('input', () => {
            this.transferCalculateRowTotal(rowId);
        });

        priceInput.addEventListener('input', () => {
            this.transferCalculateRowTotal(rowId);
        });

        removeButton.addEventListener('click', () => {
            this.transferRemoveRow(row);
        });
    }

    async transferHandleItemSearch(input, rowId) {
        const query = input.value.trim();
        const dropdown = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-autocomplete-dropdown`);

        if (query.length < 2) {
            this.transferHideDropdown(dropdown);
            return;
        }

        this.transferShowLoadingInDropdown(dropdown);

        try {
            const results = await this.transferSearchItemsFromAPI(query);
            this.transferDisplaySearchResults(dropdown, results, rowId);
        } catch (error) {
            console.error('خطأ في البحث:', error);
            dropdown.innerHTML = '<div class="transfer-back-autocomplete-item text-danger">حدث خطأ أثناء البحث</div>';
            this.transferShowDropdown(dropdown);
        }
    }

    async transferSearchItemsFromAPI(query) {
        const response = await fetch('/storage-items/search_qr', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                query: query,
                limit: 10
            })
        });

        if (!response.ok) {
            throw new Error('فشل في البحث');
        }

        const data = await response.json();
        return data.items || [];
    }

    transferDisplaySearchResults(dropdown, results, rowId) {
        if (results.length === 0) {
            dropdown.innerHTML = '<div class="transfer-back-autocomplete-item text-muted">لا توجد نتائج</div>';
        } else {
            dropdown.innerHTML = results.map((item, index) => `
                <div class="transfer-back-autocomplete-item" data-transfer-back-item-id="${item.id}" data-transfer-back-index="${index}">
                    <strong>${item.items_name || item.name}</strong><br>
                    <small class="text-muted">${item.name_ct || 'غير محدد'} - ${this.transferFormatPrice(item.unit_price || 0)}</small>
                </div>
            `).join('');

            dropdown.querySelectorAll('.transfer-back-autocomplete-item').forEach(item => {
                item.addEventListener('click', () => {
                    const itemId = item.getAttribute('data-transfer-back-item-id');
                    this.transferSelectItemFromResults(itemId, results, rowId);
                });
            });
        }

        this.transferShowDropdown(dropdown);
        this.transferCurrentSelectedIndex = -1;
    }

    transferSelectItemFromResults(itemId, results, rowId) {
        const item = results.find(i => i.id == itemId);
        if (!item) return;

        const nameInput = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-item-name-input`);
        const qrItemIdInput = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-item-qr-itemid-input`);
        const categoryInput = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-item-category-input`);
        const priceInput = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-item-price-input`);
        const dropdown = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-autocomplete-dropdown`);

        nameInput.value = item.items_name || item.name;
        nameInput.setAttribute('data-transfer-back-item-id', item.id);
        qrItemIdInput.value = item.qr_itemid || '';
        
        let categoryValue = '';
        categoryValue = item.name_ct || '';
        categoryInput.value = categoryValue;

        priceInput.value = item.unit_price || 0;

        this.transferHideDropdown(dropdown);
        this.transferCalculateRowTotal(rowId);
    }

    transferHandleKeyNavigation(e, rowId) {
        const dropdown = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-autocomplete-dropdown`);
        const items = dropdown.querySelectorAll('.transfer-back-autocomplete-item');

        if (items.length === 0) return;

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                this.transferCurrentSelectedIndex = Math.min(this.transferCurrentSelectedIndex + 1, items.length - 1);
                this.transferUpdateSelection(items);
                break;
            case 'ArrowUp':
                e.preventDefault();
                this.transferCurrentSelectedIndex = Math.max(this.transferCurrentSelectedIndex - 1, -1);
                this.transferUpdateSelection(items);
                break;
            case 'Enter':
                e.preventDefault();
                if (this.transferCurrentSelectedIndex >= 0) {
                    const selectedItem = items[this.transferCurrentSelectedIndex];
                    selectedItem.click();
                }
                break;
            case 'Escape':
                this.transferHideDropdown(dropdown);
                break;
        }
    }

    transferUpdateSelection(items) {
        items.forEach((item, index) => {
            item.classList.toggle('selected', index === this.transferCurrentSelectedIndex);
        });
    }

    transferCalculateRowTotal(rowId) {
        const quantityInput = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-item-quantity-input`);
        const priceInput = document.querySelector(`[data-transfer-back-row-id="${rowId}"].transfer-back-item-price-input`);

        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const total = quantity * price;

        this.transferCalculateGrandTotal();
    }

    transferCalculateGrandTotal() {
        const rows = document.querySelectorAll('#transferItemsTable_back tbody tr');
        let subtotal = 0;

        rows.forEach(row => {
            const quantityInput = row.querySelector('.transfer-back-item-quantity-input');
            const priceInput = row.querySelector('.transfer-back-item-price-input');

            if (quantityInput && priceInput) {
                const quantity = parseFloat(quantityInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                subtotal += quantity * price;
            }
        });

        const discountInput = document.querySelector('input[name="transfer_discount"]');
        const discountPercent = discountInput ? parseFloat(discountInput.value) || 0 : 0;
        const discountAmount = subtotal * (discountPercent / 100);
        const grandTotal = subtotal - discountAmount;

        const subtotalElement = document.getElementById('transferSubtotal');
        const discountAmountElement = document.getElementById('transferDiscountAmount');
        const grandTotalElement = document.getElementById('transferGrandTotal');

        if (subtotalElement) subtotalElement.textContent = this.transferFormatPrice(subtotal);
        if (discountAmountElement) discountAmountElement.textContent = this.transferFormatPrice(discountAmount);
        if (grandTotalElement) grandTotalElement.textContent = this.transferFormatPrice(grandTotal);
    }

    transferRemoveRow(row) {
        const rows = document.querySelectorAll('#transferItemsTable_back tbody tr');
        if (rows.length > 1) {
            row.remove();
            this.transferCalculateGrandTotal();
        } else {
            alert('يجب أن يحتوي الجدول على صف واحد على الأقل');
        }
    }

    transferShowDropdown(dropdown) {
        dropdown.style.display = 'block';
    }

    transferHideDropdown(dropdown) {
        dropdown.style.display = 'none';
    }

    transferHideAllDropdowns() {
        document.querySelectorAll('.transfer-back-autocomplete-dropdown').forEach(dropdown => {
            this.transferHideDropdown(dropdown);
        });
    }

    transferShowLoadingInDropdown(dropdown) {
        dropdown.innerHTML = '<div class="transfer-back-autocomplete-item text-center"><span class="loading-spinner"></span> جاري البحث...</div>';
        this.transferShowDropdown(dropdown);
    }

    transferFormatPrice(price) {
        return new Intl.NumberFormat('ar-IQ', {
            style: 'decimal',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(price) + ' د.ع';
    }

    async transferSaveInvoice() {
        const formData = new FormData(document.getElementById('transferForm_back'));
        const items = this.transferGetItemsData();
        console.log('Items to save:', items);
        
        if (!this.transferValidateForm(formData, items)) {
            return;
        }

        const transferData = {
            num_transfer_back: formData.get('num_transfer_back'),
            date_transfer_back: formData.get('date_transfer_back'),
            requesting_department_back: formData.get('requesting_department_back'),
            receiving_department_back: formData.get('receiving_department_back'),
            invoice_note_back: formData.get('invoice_note_back'),
            items: items,
            totals: {
                subtotal: this.transferGetNumericValue(document.getElementById('transferSubtotal')?.textContent || '0'),
                discount_amount: this.transferGetNumericValue(document.getElementById('transferDiscountAmount')?.textContent || '0'),
                grand_total: this.transferGetNumericValue(document.getElementById('transferGrandTotal')?.textContent || '0')
            }
        };

        try {
            const saveButton = document.getElementById('transferSaveInvoice_back');
            const originalText = saveButton.innerHTML;
            saveButton.innerHTML = '<span class="loading-spinner"></span> جاري الحفظ...';
            saveButton.disabled = true;

            const response = await fetch('/transfer-back-invoices/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(transferData)
            });

            const result = await response.json();

            if (!response.ok) {
                let errorMessage = result.message || 'فشل في حفظ فاتورة المرتجع';

                if (result.errors) {
                    errorMessage += '<ul style="text-align:right;">';
                    for (const field in result.errors) {
                        result.errors[field].forEach(msg => {
                            errorMessage += `<li>${msg}</li>`;
                        });
                    }
                    errorMessage += '</ul>';
                }

                throw new Error(errorMessage);
            }

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'تم حفظ فاتورة المرتجع بنجاح!',
                    confirmButtonText: 'حسناً'
                }).then(() => {
                    this.transferResetForm();
                    const modal = bootstrap.Modal.getInstance(document.getElementById('transferbackModal'));
                    if (modal) modal.hide();
                    location.reload();
                });
            } else {
                alert('تم حفظ فاتورة المرتجع بنجاح!');
                this.transferResetForm();
                const modal = bootstrap.Modal.getInstance(document.getElementById('transferbackModal'));
                if (modal) modal.hide();
                location.reload();
            }
        } catch (error) {
            console.error('خطأ في حفظ فاتورة المرتجع:', error);

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ أثناء الحفظ',
                    html: error.message,
                    confirmButtonText: 'حسناً'
                });
            } else {
                alert('حدث خطأ أثناء حفظ فاتورة المرتجع: ' + error.message);
            }
        } finally {
            const saveButton = document.getElementById('transferSaveInvoice_back');
            saveButton.innerHTML = '<i class="fas fa-paper-plane me-1"></i>حفظ الفاتورة';
            saveButton.disabled = false;
        }
    }

    transferGetItemsData() {
        const rows = document.querySelectorAll('#transferItemsTable_back tbody tr');
        const items = [];

        rows.forEach(row => {
            const nameInput = row.querySelector('.transfer-back-item-name-input');
            const qrItemIdInput = row.querySelector('.transfer-back-item-qr-itemid-input');
            const categoryInput = row.querySelector('.transfer-back-item-category-input');
            const quantityInput = row.querySelector('.transfer-back-item-quantity-input');
            const priceInput = row.querySelector('.transfer-back-item-price-input');

            if (nameInput.value.trim()) {
                items.push({
                    name: nameInput.value.trim(),
                    category: categoryInput.value.trim(),
                    quantity: parseFloat(quantityInput.value) || 0,
                    price: parseFloat(priceInput.value) || 0,
                    qr_itemid: qrItemIdInput.value.trim() || null,
                    total: (parseFloat(quantityInput.value) || 0) * (parseFloat(priceInput.value) || 0),
                    discount: 0
                });
            }
        });

        return items;
    }

    transferGetNumericValue(formattedText) {
        return parseFloat(formattedText.replace(/[^\d.-]/g, '')) || 0;
    }

    transferValidateForm(formData, items) {
        if (!formData.get('num_transfer_back')) {
            alert('يرجى إدخال رقم فاتورة المرتجع');
            return false;
        }

        if (!formData.get('date_transfer_back')) {
            alert('يرجى إدخال تاريخ فاتورة المرتجع');
            return false;
        }

        if (!formData.get('requesting_department_back')) {
            alert('يرجى اختيار الجهة المرسلة');
            return false;
        }

        if (!formData.get('receiving_department_back')) {
            alert('يرجى اختيار الجهة المستلمة');
            return false;
        }

        if (formData.get('requesting_department_back') === formData.get('receiving_department_back')) {
            alert('لا يمكن أن تكون الجهة المرسلة والمستلمة نفس الجهة');
            return false;
        }

        if (items.length === 0) {
            alert('يرجى إضافة صنف واحد على الأقل');
            return false;
        }

        for (let item of items) {
            if (!item.name || item.quantity <= 0 || item.price <= 0) {
                alert('يرجى التأكد من إدخال جميع بيانات الأصناف بشكل صحيح');
                return false;
            }
        }

        return true;
    }

    transferResetForm() {
        document.getElementById('transferForm_back').reset();
        document.querySelector('#transferItemsTable_back tbody').innerHTML = '';
        this.transferRowCounter = 0;
        this.transferAddNewRow();
        this.transferCalculateGrandTotal();
    }
}

// تهيئة النظام عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', () => {
    new TransferBackSystem();
});