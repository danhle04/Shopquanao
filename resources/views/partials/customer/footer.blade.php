<footer class="customer-footer">
    <div class="footer-brand">
        <img
            class="brand-logo footer-brand-logo"
            src="{{ asset('images/kinetic-roots-logo-dark.png') }}"
            data-logo-light="{{ asset('images/kinetic-roots-logo-dark.png') }}"
            data-logo-dark="{{ asset('images/kinetic-roots-logo-light.png') }}"
            alt="KINETIC ROOTS"
        >
        <p>Local streetwear brand dành cho những bạn trẻ thích phong cách tối giản, cá tính và dễ mặc mỗi ngày.</p>
    </div>

    <div>
        <h4>Mua sắm</h4>
        <a href="{{ route('products.index') }}">Tất cả sản phẩm</a>
        <a href="{{ route('products.index', ['sort' => 'price_asc']) }}">Giá tốt</a>

        <a href="{{ route('products.index', ['sort' => 'created_desc']) }}">Hàng mới về</a>

        <!-- <a href="{{ route('products.index', ['sort' => 'price_desc']) }}">Hàng mới về</a> -->

    </div>

    <div>
        <h4>Hỗ trợ</h4>

        <a href="{{ route('home') }}#size-guide">Hướng dẫn chọn size</a>
        <a href="{{ route('home') }}#return-policy">Chính sách đổi trả</a>
        <a href="{{ route('home') }}#store-contact">Liên hệ cửa hàng</a>

        <!-- <a href="#">Hướng dẫn chọn size</a>
        <a href="#">Chính sách đổi trả</a>
        <a href="#">Liên hệ cửa hàng</a> -->

    </div>

    <div>
        <h4>Newsletter</h4>
        <p>Nhận thông tin drop mới, mã giảm giá và lookbook mới nhất.</p>
        <form class="footer-form" id="newsletter-form">
            <input type="email" id="newsletter-email" placeholder="Email của bạn" required>
            <button type="submit">Đăng ký</button>
        </form>
        <p class="newsletter-message" id="newsletter-message" aria-live="polite"></p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('newsletter-form');
        const input = document.getElementById('newsletter-email');
        const message = document.getElementById('newsletter-message');

        if (!form || !input || !message) return;

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const email = input.value.trim();
            if (!email) return;

            const savedEmails = JSON.parse(localStorage.getItem('rebel_newsletter_emails') || '[]');
            if (!savedEmails.includes(email)) {
                savedEmails.push(email);
                localStorage.setItem('rebel_newsletter_emails', JSON.stringify(savedEmails));
            }

            message.textContent = 'Đã ghi nhận email của bạn. KINETIC ROOTS sẽ gửi thông tin mới nhất khi có drop mới.';
            input.value = '';
        });
    });
</script>
<!-- 
        <form class="footer-form">
            <input type="email" placeholder="Email của bạn">
            <button type="button">Đăng ký</button>
        </form>
    </div> 
</footer>-->

