var CartSync = {
    get: function() {
        try { return JSON.parse(localStorage.getItem('kopi_ranting_cart') || '{}'); } catch(e) { return {}; }
    },
    totalQty: function() {
        return Object.values(this.get()).reduce(function(s,i){ return s+i.qty; }, 0);
    },
    updateBadges: function() {
        var qty = this.totalQty();
        document.querySelectorAll('.cart-badge-count').forEach(function(el) {
            el.textContent = qty > 9 ? '9+' : qty;
            if (qty > 0) el.classList.remove('hidden');
            else el.classList.add('hidden');
        });
    }
};