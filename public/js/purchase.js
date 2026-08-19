
        class ProcurementSystem {
            constructor() {
                this.currentSelectedIndex = -1;
                this.rowCounter = 0;
                this.baseUrl = '';
                this.init();
            }

            init() {
                this.addEventListeners();
                this.addNewRow();
            }

            addEventListeners() {
                document.getElementById('addItemRow').addEventListener('click', () => {
                    this.addNewRow();
                });

                document.getElementById('saveInvoice').addEventListener('click', () => {
                    this.saveInvoice();
                });

                const discountInput = document.querySelector('input[name="discount"]');
                if (discountInput) {
                    discountInput.addEventListener('input', () => {
                        this.calculateGrandTotal();
                    });
                }

                document.addEventListener('click', (e) => {
                    if (!e.target.closest('.autocomplete-container')) {
                        this.hideAllDropdowns();
                    }
                });
            }

            addNewRow() {
                const tbody = document.querySelector('#itemsTable tbody');
                const row = document.createElement('tr');
                row.innerHTML = this.getRowHTML(this.rowCounter);
                tbody.appendChild(row);

                this.attachRowEventListeners(row, this.rowCounter);
                this.rowCounter++;
            }

            getRowHTML(rowId) {
                return `
            <td>
                <div class="autocomplete-container">
                    <input type="text" 
                           class="form-control item-name-input" 
                           placeholder="اسم الصنف" 
                           data-row-id="${rowId}">
                    <div class="autocomplete-dropdown" data-row-id="${rowId}"></div>
                </div>
            </td>
            <td>
                <input type="text" 
                       class="form-control item-category-input" 
                       placeholder="التصنيف" 
                       readonly 
                       data-row-id="${rowId}">
            </td>
            <td>
                <input type="number" 
                       class="form-control item-quantity-input" 
                       placeholder="الكمية" 
                       value="1" 
                       min="1" 
                       step="1" 
                       data-row-id="${rowId}">
            </td>
            <td>
                <input type="number" 
                       class="form-control item-price-input" 
                       placeholder="0.00" 
                       min="0" 
                       step="0.01" 
                       data-row-id="${rowId}">
            </td>
            <td>
                <span class="fw-bold text-primary item-total" data-row-id="${rowId}">0.00 د.ع</span>
            </td>
            <td>
                <button type="button" 
                        class="btn btn-outline-danger btn-sm remove-item" 
                        data-row-id="${rowId}">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
            }

            attachRowEventListeners(row, rowId) {
                const nameInput = row.querySelector('.item-name-input');
                const quantityInput = row.querySelector('.item-quantity-input');
                const priceInput = row.querySelector('.item-price-input');
                const removeButton = row.querySelector('.remove-item');

                nameInput.addEventListener('input', (e) => {
                    this.handleItemSearch(e.target, rowId);
                });

                nameInput.addEventListener('keydown', (e) => {
                    this.handleKeyNavigation(e, rowId);
                });

                quantityInput.addEventListener('input', () => {
                    this.calculateRowTotal(rowId);
                });

                priceInput.addEventListener('input', () => {
                    this.calculateRowTotal(rowId);
                });

                removeButton.addEventListener('click', () => {
                    this.removeRow(row);
                });
            }

            async handleItemSearch(input, rowId) {
                const query = input.value.trim();
                const dropdown = document.querySelector(`[data-row-id="${rowId}"].autocomplete-dropdown`);

                if (query.length < 2) {
                    this.hideDropdown(dropdown);
                    return;
                }

                this.showLoadingInDropdown(dropdown);

                try {
                    const results = await this.searchItemsFromAPI(query);
                    this.displaySearchResults(dropdown, results, rowId);
                } catch (error) {
                    console.error('خطأ في البحث:', error);
                    dropdown.innerHTML = '<div class="autocomplete-item text-danger">حدث خطأ أثناء البحث</div>';
                    this.showDropdown(dropdown);
                }
            }

            async searchItemsFromAPI(query) {
                const response = await fetch('/storage-items/search', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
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

            displaySearchResults(dropdown, results, rowId) {
                if (results.length === 0) {
                    dropdown.innerHTML = `
                       <span class="text-muted">لا توجد نتائج</span>
    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newItemModal">
        <i class="fas fa-plus-circle"></i> إضافة
    </button>`;
                } else {
                    dropdown.innerHTML = results.map((item, index) => `
                <div class="autocomplete-item" data-item-id="${item.id}" data-index="${index}">
                    <strong>${item.items_name || item.name}</strong><br>
                    <small class="text-muted">${item.category ? (item.category.name_ct || item.category) : 'غير محدد'} - ${this.formatPrice(item.price || 0)}</small>
                </div>
            `).join('');

                    dropdown.querySelectorAll('.autocomplete-item').forEach(item => {
                        item.addEventListener('click', () => {
                            const itemId = item.getAttribute('data-item-id');
                            this.selectItemFromResults(itemId, results, rowId);
                        });
                    });
                }

                this.showDropdown(dropdown);
                this.currentSelectedIndex = -1;
            }

            selectItemFromResults(itemId, results, rowId) {
                const item = results.find(i => i.id == itemId);
                if (!item) return;

                const nameInput = document.querySelector(`[data-row-id="${rowId}"].item-name-input`);
                const categoryInput = document.querySelector(`[data-row-id="${rowId}"].item-category-input`);
                const priceInput = document.querySelector(`[data-row-id="${rowId}"].item-price-input`);
                const dropdown = document.querySelector(`[data-row-id="${rowId}"].autocomplete-dropdown`);

                nameInput.value = item.items_name || item.name;
                nameInput.setAttribute('data-item-id', item.id);

                // تعامل مع أنواع البيانات المختلفة للفئة
                let categoryValue = '';
                if (item.category) {
                    if (typeof item.category === 'object' && item.category.name_ct) {
                        categoryValue = item.category.name_ct;
                    } else if (typeof item.category === 'string') {
                        categoryValue = item.category;
                    }
                }
                categoryInput.value = categoryValue;
                priceInput.value = item.price || 0;

                this.hideDropdown(dropdown);
                this.calculateRowTotal(rowId);
            }

            handleKeyNavigation(e, rowId) {
                const dropdown = document.querySelector(`[data-row-id="${rowId}"].autocomplete-dropdown`);
                const items = dropdown.querySelectorAll('.autocomplete-item');

                if (items.length === 0) return;

                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        this.currentSelectedIndex = Math.min(this.currentSelectedIndex + 1, items.length - 1);
                        this.updateSelection(items);
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        this.currentSelectedIndex = Math.max(this.currentSelectedIndex - 1, -1);
                        this.updateSelection(items);
                        break;
                    case 'Enter':
                        e.preventDefault();
                        if (this.currentSelectedIndex >= 0) {
                            const selectedItem = items[this.currentSelectedIndex];
                            selectedItem.click();
                        }
                        break;
                    case 'Escape':
                        this.hideDropdown(dropdown);
                        break;
                }
            }

            updateSelection(items) {
                items.forEach((item, index) => {
                    item.classList.toggle('selected', index === this.currentSelectedIndex);
                });
            }

            calculateRowTotal(rowId) {
                const quantityInput = document.querySelector(`[data-row-id="${rowId}"].item-quantity-input`);
                const priceInput = document.querySelector(`[data-row-id="${rowId}"].item-price-input`);
                const totalSpan = document.querySelector(`[data-row-id="${rowId}"].item-total`);

                const quantity = parseFloat(quantityInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const total = quantity * price;

                totalSpan.textContent = this.formatPrice(total);
                this.calculateGrandTotal();
            }

            calculateGrandTotal() {
                const rows = document.querySelectorAll('#itemsTable tbody tr');
                let subtotal = 0;

                rows.forEach(row => {
                    const quantityInput = row.querySelector('.item-quantity-input');
                    const priceInput = row.querySelector('.item-price-input');

                    if (quantityInput && priceInput) {
                        const quantity = parseFloat(quantityInput.value) || 0;
                        const price = parseFloat(priceInput.value) || 0;
                        subtotal += quantity * price;
                    }
                });

                const discountInput = document.querySelector('input[name="discount"]');
                const discountPercent = discountInput ? parseFloat(discountInput.value) || 0 : 0;
                const discountAmount = subtotal * (discountPercent / 100);
                const grandTotal = subtotal - discountAmount;

                document.getElementById('subtotal').textContent = this.formatPrice(subtotal);
                document.getElementById('discountAmount').textContent = this.formatPrice(discountAmount);
                document.getElementById('grandTotal').textContent = this.formatPrice(grandTotal);
            }

            removeRow(row) {
                const rows = document.querySelectorAll('#itemsTable tbody tr');
                if (rows.length > 1) {
                    row.remove();
                    this.calculateGrandTotal();
                } else {
                    alert('يجب أن يحتوي الجدول على صف واحد على الأقل');
                }
            }

            showDropdown(dropdown) {
                dropdown.style.display = 'block';
            }

            hideDropdown(dropdown) {
                dropdown.style.display = 'none';
            }

            hideAllDropdowns() {
                document.querySelectorAll('.autocomplete-dropdown').forEach(dropdown => {
                    this.hideDropdown(dropdown);
                });
            }

            showLoadingInDropdown(dropdown) {
                dropdown.innerHTML =
                    '<div class="autocomplete-item text-center"><span class="loading-spinner"></span> جاري البحث...</div>';
                this.showDropdown(dropdown);
            }

            formatPrice(price) {
                return new Intl.NumberFormat('ar-IQ', {
                    style: 'decimal',
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(price) + ' د.ع';
            }

            async saveInvoice() {
                const formData = new FormData(document.getElementById('procurementForm'));
                const items = this.getItemsData();

                if (!this.validateForm(formData, items)) {
                    return;
                }

                const invoiceData = {
                    num_pur: formData.get('num_pur'),
                    supplier_name: formData.get('supplier_name'),
                    date_pur: formData.get('date_pur'),
                    requesting_department: formData.get('side_reque'),
                    invoice_note: formData.get('invoice_note'),
                    items: items,
                    totals: {
                        subtotal: this.getNumericValue(document.getElementById('subtotal').textContent),
                        discount_amount: this.getNumericValue(document.getElementById('discountAmount')
                            .textContent),
                        grand_total: this.getNumericValue(document.getElementById('grandTotal').textContent)
                    }
                };

                try {
                    const saveButton = document.getElementById('saveInvoice');
                    const originalText = saveButton.innerHTML;
                    saveButton.innerHTML = '<span class="loading-spinner"></span> جاري الحفظ...';
                    saveButton.disabled = true;

                    const response = await fetch('/procurement-invoices/store', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content')
                        },
                        body: JSON.stringify(invoiceData)
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        throw new Error(errorData.message || 'فشل في حفظ الفاتورة');
                    }

                    const result = await response.json();
                    const countqr = result.items_info.length;
                    const qrname =result.qr_codes; 
                    const detlas = result.items_info;
                                
                    Swal.fire({
                icon: 'success',
                title: 'تم حفظ الفاتورة بنجاح!',
                text: `تم إنشاء ${result.total_items} رمز QR للأصناف`,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-print"></i> طباعة رموز QR',
                cancelButtonText: 'إغلاق',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d'
            }).then((resultsw) => {
                console.log(result);
                if (resultsw.isConfirmed) {
                    // طباعة رموز QR
                    this.generateQRs({qrname,countqr,detlas});
                  
                } else {
                    // إعادة تعيين النموذج وإغلاق المودال
                    this.resetForm();
                    this.closeModal();
                    location.reload();
                }
            });
                } catch (error) {
                    console.error('خطأ في حفظ الفاتورة:', error);
                    alert('حدث خطأ أثناء حفظ الفاتورة: ' + error.message);
                } finally {
                    const saveButton = document.getElementById('saveInvoice');
                    saveButton.innerHTML = '<i class="fas fa-paper-plane me-1"></i>حفظ الفاتورة';
                    saveButton.disabled = false;
                }
            }

          
    generateQRs({qrname,countqr,detlas}) {
        console.log(qrname);
        console.log(countqr);
        const container = document.getElementById("qrs");
        container.innerHTML = "";
        let count = 0;

    for (let i = 1; i <= parseInt(countqr); i++) {
    const qrDiv = document.createElement("div");
    qrDiv.className = "qr-box";

    // اسم المنتج (أعلى الكود)
    const title = document.createElement("p");
    title.textContent = detlas[i - 1].product_name;
    title.style.textAlign = "center";

    const qrText = qrname[i - 1]; // النص داخل الـ QR

    // عنصر لعرض qrText أسفل الكود
    const qrCodeText = document.createElement("p");
    qrCodeText.textContent = qrText;
    qrCodeText.style.textAlign = "center";
    qrCodeText.style.fontSize = "12px"; // يمكنك التحكم في الحجم حسب رغبتك

    // إنشاء كود QR
    const qr = new QRCode(qrDiv, {
        text: qrText,
        width: 128,
        height: 128,
        correctLevel: QRCode.CorrectLevel.L,
    });

    // ترتيب العناصر داخل qrDiv
    qrDiv.insertBefore(title, qrDiv.firstChild);          // اسم المنتج في الأعلى
    setTimeout(() => {
        qrDiv.appendChild(qrCodeText);                    // qrText أسفل الكود

        container.appendChild(qrDiv);
        count++;

        if (count === countqr) {
            setTimeout(() => {
                const printContents = container.innerHTML;

                const printWindow = window.open('', '', 'height=600,width=800');
                printWindow.document.write(`
                    <html>
                    <head>
                        <title>طباعة رموز QR</title>
                        <style>
                            body { direction: rtl; font-family: Tahoma, Arial, sans-serif; }
                            .qr-box { display: inline-block; margin: 10px; text-align: center; }
                            p { margin: 4px 0; }
                        </style>
                    </head>
                    <body>
                        ${printContents}
                    </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.focus();
                printWindow.print();
                printWindow.close();
            }, 500);
        }
    }, i * 100);
}

    }   
    
    getItemsData() {
                const rows = document.querySelectorAll('#itemsTable tbody tr');
                const items = [];

                rows.forEach(row => {
                    const nameInput = row.querySelector('.item-name-input');
                    const categoryInput = row.querySelector('.item-category-input');
                    const quantityInput = row.querySelector('.item-quantity-input');
                    const priceInput = row.querySelector('.item-price-input');

                    if (nameInput.value.trim()) {
                        items.push({
                            storage_item_id: nameInput.getAttribute('data-item-id') || null,
                            name: nameInput.value.trim(),
                            category: categoryInput.value.trim(),
                            quantity: parseFloat(quantityInput.value) || 0,
                            price: parseFloat(priceInput.value) || 0,
                            total: (parseFloat(quantityInput.value) || 0) * (parseFloat(priceInput
                                .value) || 0),
                            discount: 0 // يمكن إضافة حقل خصم لكل صنف إذا لزم الأمر
                        });
                    }
                });

                return items;
            }

            getNumericValue(formattedText) {
                return parseFloat(formattedText.replace(/[^\d.-]/g, '')) || 0;
            }

            validateForm(formData, items) {
                if (!formData.get('side_reque')) {
                    alert('يرجى اختيار الجهة الطالبة');
                    return false;
                }

                if (!formData.get('supplier_name')) {
                    alert('يرجى إدخال اسم المورد');
                    return false;
                }

                if (!formData.get('date_pur')) {
                    alert('يرجى إدخال تاريخ الشراء');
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
                    if (!item.storage_item_id) {
                        alert('يرجى اختيار صنف من القائمة وليس كتابة اسم مخصص');
                        return false;
                    }
                }

                return true;
            }

            resetForm() {
                document.getElementById('procurementForm').reset();
                document.querySelector('#itemsTable tbody').innerHTML = '';
                this.rowCounter = 0;
                this.addNewRow();
                this.calculateGrandTotal();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            new ProcurementSystem();
        });

        
        
    