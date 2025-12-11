localStorage.setItem("collapsedGroups", JSON.stringify(["Media","Admin","Admin Functions","Leads","Products","Filament Shield"]));

// MutationObserver to recalculate totals when items are deleted
const repeaterContainer = document.querySelector('[data-sortable-container], .fi-fo-repeater');
if (repeaterContainer) {
    const observer = new MutationObserver(function(mutationsList) {
        for (const mutation of mutationsList) {
            if (mutation.type === 'childList' && (mutation.removedNodes.length > 0 || mutation.addedNodes.length > 0)) {
                calculateTotals();
            }
        }
    });
    observer.observe(repeaterContainer, { childList: true, subtree: true });
}
// Updated JavaScript code for Filament Repeater calculations
window.calculateAmount = function(element) {
    // Find the closest repeater item container
    console.log("Calculating amount for element");
    const repeaterItem = element ? element.closest('[data-sortable-item]') || element.closest('.fi-fo-repeater-item') : null;
    
    let quantity, unitRate, amountInput;
    
    if (repeaterItem) {
        // For items inside repeater
        const quantityInput = repeaterItem.querySelector('input[id*="quantity"]');
        const unitRateInput = repeaterItem.querySelector('input[id*="unit_rate"]');
        amountInput = repeaterItem.querySelector('input[id*="amount"]');
        
        quantity = parseFloat(quantityInput?.value) || 0;
        unitRate = parseFloat(unitRateInput?.value) || 0;
    } else {
        // For standalone fields (fallback)
        quantity = parseFloat(document.getElementById('quantity')?.querySelector('input')?.value) || 0;
        unitRate = parseFloat(document.getElementById('unit_rate')?.querySelector('input')?.value) || 0;
        amountInput = document.getElementById('amount')?.querySelector('input');
    }
    console.log("Quantity:", quantity, "Unit Rate:", unitRate);
    // Calculate amount
    let amount = quantity * unitRate;

    // Set amount
    if (amountInput) {
        amountInput.value = amount.toFixed(2);
        amountInput.dispatchEvent(new Event('input'));
    }

    // Calculate totals for all items
    calculateTotals();
};

// Function to calculate totals from all repeater items
window.calculateTotals = function() {
    let totalAmount = 0;

    // First, recalculate amount for all items
    const repeaterItems = document.querySelectorAll('[data-sortable-item], .fi-fo-repeater-item');
    repeaterItems.forEach(item => {
        const quantityInput = item.querySelector('input[id*="quantity"]');
        const unitRateInput = item.querySelector('input[id*="unit_rate"]');
        const amountInput = item.querySelector('input[id*="amount"]');
        const quantity = parseFloat(quantityInput?.value) || 0;
        const unitRate = parseFloat(unitRateInput?.value) || 0;
        const amount = quantity * unitRate;
        if (amountInput) {
            amountInput.value = amount.toFixed(2);
        }

        totalAmount += amount;
    });

    // Get courier charge and tax data
    let courierCharge = parseFloat(document.getElementById('courier_charge')?.querySelector('input')?.value) || 0;
    let exemptCourier = document.getElementById('data.exempt_tax_on_courier')?.checked || false;
    let taxPercent = parseFloat(document.getElementById('tax_percentage')?.querySelector('input')?.value) || 0;

    // Calculate taxable amount
    let taxableAmount = totalAmount;
    if (!exemptCourier) {
        taxableAmount += courierCharge;
    }

    // Calculate tax
    let taxAmount = (taxableAmount * taxPercent) / 100;
    let totalBeforeTax = totalAmount + courierCharge;
    let totalAfterTax = totalBeforeTax + taxAmount;

    // Set totals in fields
    let totalBeforeTaxInput = document.getElementById('total_before_tax')?.querySelector('input');
    if (totalBeforeTaxInput) {
        totalBeforeTaxInput.value = totalBeforeTax.toFixed(2);
        totalBeforeTaxInput.dispatchEvent(new Event('input'));
    }

    let taxAmountInput = document.getElementById('tax_amount')?.querySelector('input');
    if (taxAmountInput) {
        taxAmountInput.value = taxAmount.toFixed(2);
        taxAmountInput.dispatchEvent(new Event('input'));
    }

    let totalAfterTaxInput = document.getElementById('total_after_tax')?.querySelector('input');
    if (totalAfterTaxInput) {
        totalAfterTaxInput.value = totalAfterTax.toFixed(2);
        totalAfterTaxInput.dispatchEvent(new Event('input'));
    }
};

// Event delegation for dynamic elements
document.addEventListener('input', function(e) {
    const target = e.target;
    
    // Check if the input is quantity or unit_rate
    if (target.id && (target.id.includes('quantity') || target.id.includes('unit_rate'))) {
        calculateAmount(target);
    }
    
    // Check if it's courier charge or tax percentage
    if (target.id && (target.id.includes('courier_charge') || target.id.includes('tax_percentage'))) {
        calculateTotals();
    }
});

// Event delegation for checkbox changes
document.addEventListener('change', function(e) {
    const target = e.target;

    // Existing event for exempt_tax_on_courier
    if (target.id && target.id.includes('exempt_tax_on_courier')) {
        calculateTotals();
    }

    // New event for "Same as billing address" checkbox
    if (target.id === 'sameAsBilling') {
        const billingInput = document.getElementById('data.billing_address');
        const shippingInput = document.getElementById('data.shipping_address');
        // console.log(billingInput, shippingInput)
        if (billingInput && shippingInput) {
            if (target.checked) {
                shippingInput.value = billingInput.value;
                shippingInput.dispatchEvent(new Event('input', { bubbles: true }));
                shippingInput.dispatchEvent(new Event('change', { bubbles: true }));
                shippingInput.setAttribute('disabled', 'disabled');
            } else {
                shippingInput.removeAttribute('disabled');
            }
        }
    }
});
