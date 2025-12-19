<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Company Info -->
            <div class="footer-section">
                <h3>Laundry Shop</h3>
                <p>Professional laundry services for all your needs. We provide quality cleaning services with care and attention to detail.</p>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('categories.index') }}">Categories</a></li>
                    <li><a href="{{ route('products.index') }}">Products</a></li>
                    <li><a href="{{ route('contact.index') }}">Contact</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="footer-section">
                <h4>Contact Info</h4>
                <ul>
                    <li><i class="fas fa-user"></i> Kanwar Lal</li>
                    <li><i class="fas fa-envelope"></i> bscs2312238@szabist.pk</li>
                    <li><i class="fas fa-phone"></i> 033312356</li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Laundry Shop. All rights reserved.</p>
        </div>
    </div>
</footer>

