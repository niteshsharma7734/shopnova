import './bootstrap';
import Alpine from 'alpinejs';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import Chart from 'chart.js/auto';
import { createIcons, icons } from 'lucide';
import AOS from 'aos';

window.Alpine = Alpine;
window.Swiper = Swiper;
window.SwiperModules = { Navigation, Pagination, Autoplay };
window.Chart = Chart;

window.refreshLucideIcons = () => {
    createIcons({ icons });
};

window.showNovaToast = (message, type = 'success') => {
    window.dispatchEvent(new CustomEvent('nova-toast', { detail: { message, type } }));
};

window.addToCartAjax = async (productId, variantId = null, quantity = 1) => {
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({
                product_id: productId,
                product_variant_id: variantId,
                quantity,
            }),
        });
        const data = await res.json();
        if (!res.ok) {
            window.showNovaToast(data.message || 'Could not add item to cart.', 'error');
            return;
        }
        document.querySelectorAll('[data-cart-count]').forEach((el) => {
            el.textContent = data.cart_count;
        });
        window.showNovaToast(data.message || 'Added to cart!');
    } catch {
        window.showNovaToast('Network error adding to cart.', 'error');
    }
};

window.toggleWishlistAjax = async (productId, btn = null) => {
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const res = await fetch('/account/wishlist/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ product_id: productId }),
        });
        if (res.status === 401) {
            window.location.href = '/login';
            return;
        }
        const data = await res.json();
        if (res.ok) {
            document.querySelectorAll('[data-wishlist-count]').forEach((el) => {
                el.textContent = data.wishlist_count;
            });
            if (btn) {
                btn.classList.toggle('text-[#FF6B6B]', data.added);
                btn.classList.toggle('text-slate-400', !data.added);
            }
            window.showNovaToast(data.message || 'Wishlist updated!');
        }
    } catch {
        window.showNovaToast('Please sign in to save wishlist items.', 'error');
    }
};

document.addEventListener('DOMContentLoaded', () => {
    window.refreshLucideIcons();
    AOS.init({
        duration: 550,
        once: true,
        offset: 40,
    });

    document.querySelectorAll('.nova-hero-swiper').forEach((el) => {
        new Swiper(el, {
            modules: [Navigation, Pagination, Autoplay],
            loop: true,
            autoplay: { delay: 4800, disableOnInteraction: false },
            pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
            navigation: {
                nextEl: el.querySelector('.swiper-button-next'),
                prevEl: el.querySelector('.swiper-button-prev'),
            },
        });
    });
});

Alpine.start();
