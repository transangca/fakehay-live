<?php $options_header = ['title' => 'Kho Mã Nguồn']; ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/head.php'); ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/nav.php'); ?>
    <main class="lg:max-w-[calc(100%_-_280px)] mx-auto thanhdieu-refresh mb-10">
    <div class="flex w-full flex-col items-center justify-between gap-4 sm:flex-row">
        <div class="flex w-full items-center gap-4 sm:w-auto">
            <div
                class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-lg nui-has-icon w-full sm:w-auto">
                <div class="nui-input-outer">
                    <div>
                        <input type="text" class="nui-input" placeholder="Có không giữ mất thì tìm...">
                        <div class="nui-input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                aria-hidden="true" role="img" class="icon nui-input-icon-inner" width="1em" height="1em"
                                viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21l-4.3-4.3"></path>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="nui-message nui-message-rounded-lg nui-message-warning nui-has-icon">
            <div class="nui-message-icon-outer">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                    role="img" class="icon nui-message-icon" width="1em" height="1em" viewBox="0 0 256 256">
                    <path fill="currentColor"
                        d="m227.31 80.23l-51.54-51.54A16.13 16.13 0 0 0 164.45 24h-72.9a16.13 16.13 0 0 0-11.32 4.69L28.69 80.23A16.13 16.13 0 0 0 24 91.55v72.9a16.13 16.13 0 0 0 4.69 11.32l51.54 51.54A16.13 16.13 0 0 0 91.55 232h72.9a16.13 16.13 0 0 0 11.32-4.69l51.54-51.54a16.13 16.13 0 0 0 4.69-11.32v-72.9a16.13 16.13 0 0 0-4.69-11.32M120 80a8 8 0 0 1 16 0v56a8 8 0 0 1-16 0Zm8 104a12 12 0 0 1-12-12a12 12 0 0 1 12-12a12 12 0 0 1 0 24">
                    </path>
                </svg>
            </div>
            <span class="nui-message-inner-text font-bold">Nếu có bất kỳ code nào lỗi đừng ngại báo lỗi vào:&nbsp;<a
                    data-target-href-open="https://t.me/ThanhPhucVn" class="text-nowrap text-primary-500"
                    href="javascript:void(0)">📞 Telegram</a></span>
        </div>
        <div class="flex w-full items-center justify-end gap-4 sm:w-auto">
            <div class="nui-card nui-card-rounded-lg nui-card-default min-w-[340px]">
                <div class="grid grid-cols-3 p-3">
                    <div class="relative flex flex-col text-center">
                        <span
                            class="text-muted-800 dark:text-muted-100 font-sans text-2xl font-bold">1                        </span>
                        <p class="text-muted-400 font-sans text-xs">Kho Mã Nguồn </p>
                        <span class="bg-primary-500 absolute end-0 top-0 size-2 rounded-full"></span>
                    </div>
                    <div class="relative flex flex-col text-center">
                        <span
                            class="text-muted-800 dark:text-muted-100 font-sans text-2xl font-bold">0</span>
                        <p class="text-muted-400 font-sans text-xs"> Bạn Đã Mua </p>
                        <span class="bg-success-500 absolute end-0 top-0 size-2 rounded-full"></span>
                    </div>
                    <div class="relative flex flex-col text-center">
                        <span class="text-muted-800 dark:text-muted-100 font-sans text-2xl font-bold">
                            3 </span>
                        <p class="text-muted-400 font-sans text-xs"> Tổng Đã Bán </p>
                        <span class="absolute end-0 top-0 size-2 rounded-full bg-amber-500"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="ltablet:grid-cols-4 grid w-full gap-4 sm:grid-cols-3 lg:grid-cols-4 mt-8 select-none">
                <div class="nui-card nui-card-rounded-lg nui-card-default group p-3 shadow-lg posts-item">
            <div class="relative cursor-pointer" onclick="openImageGallery(001)">
                <img src="/public/src/vtd/img/main/loading.gif" data-src="https://i.postimg.cc/3JQxfX9p/image.png"
                    class="h-40 w-full rounded-lg object-cover lazyload">
                <span data-nui-tooltip="Giá: 6.000.000đ - Mã code #001"
                    class="nui-tag nui-tag-sm nui-tag-rounded-full nui-tag-pastel nui-tag-primary font-bold absolute start-3 top-3 translate-y-1 opacity-1 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                    Giá: 6.000.000đ - Mã code #001                </span>
            </div>
            <div>
                <div class="mb-6 mt-3" data-nui-tooltip="Xem chi tiết code: #001">
                    <a class="nui-heading nui-heading-md nui-weight-medium nui-lead-snug line-clamp-2 text-gray-800 dark:text-gray-100 cursor-pointer hover-transform"
                        tag="h3" href="#">
                        Code Fake Bill Giống OkBill.Org</a>
                        <p class="text-sm" style="color: grey">Giá: 6.000.000đ</p>
                </div>
                <div class="mt-auto flex items-center gap-2">
                    <div class="nui-avatar nui-avatar-xs nui-avatar-rounded-full bg-muted-500/20 text-muted-500">
                        <div class="nui-avatar-inner pointer-events-none">
                            <img src="https://i.postimg.cc/K8Frbgc3/b161c742-3826-4f99-8459-7a9b1c80e605.jpg"
                                class="nui-avatar-img nui-avatar-rounded-full">
                        </div>
                    </div>
                   <div class="leading-none">
                        <h4 class="text-muted-800 dark:text-muted-100 font-sans text-sm font-medium leading-tight">
                            ThanhPhuc                        </h4>
                        <p class="text-muted-400 font-sans text-xs time-ago" data-timeago="2025-06-11 23:05:01">1 tuần trước                        </p>
                    </div>
                    <div class="ms-auto">
                                                <button data-product-id="001"
                            data-product-price="6.000.000đ" type="button"
                            class="router-link-active router-link-exact-active order-product nui-button-action nui-button-primary nui-button-rounded-sm">
                            <i class="ri-shopping-cart-line me-1"></i>
                            <span>Mua Ngay</span>
                        </button>
                                            </div>
                </div>
            </div>
        </div>
            </div>
            <div class="mb-6 mt-6">
        <div class="nui-pagination nui-pagination-rounded-lg nui-pagination-primary">
            <ul class="nui-pagination-list nui-pagination-rounded-lg">
                                                <li><a href="#"
                        class="nui-pagination-link nui-pagination-rounded-lg nui-active">1</a>
                </li>
                                            </ul>
            <div class="nui-pagination-buttons nui-pagination-rounded-lg">
                                                <a href="#" data-nui-tooltip="Trang kế tiếp"
                    class="router-link-active router-link-exact-active nui-pagination-button" tabindex="0">
                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                        class="icon pagination-button-icon" width="1em" height="1em" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="m9 18l6-6l-6-6"></path>
                    </svg>
                </a>
                            </div>
        </div>
    </div>
    
    <!-- Modal for image gallery -->
    <div id="imageGalleryModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center hidden">
        <div class="relative w-full max-w-6xl mx-4">
            <!-- Close button -->
            <button onclick="closeImageGallery()" class="absolute top-2 right-2 z-50 text-white text-3xl bg-red-600 hover:bg-red-700 rounded-full w-12 h-12 flex items-center justify-center shadow-lg">
                &times;
            </button>
            
            <!-- Main image -->
            <div class="relative overflow-hidden rounded-lg">
                <img id="galleryMainImage" src="" class="w-full h-auto max-h-[80vh] object-contain rounded-lg">
                
                <!-- Navigation arrows -->
                <button onclick="prevImage()" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white bg-black bg-opacity-50 hover:bg-opacity-75 rounded-full w-10 h-10 flex items-center justify-center">
                    &#10094;
                </button>
                <button onclick="nextImage()" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white bg-black bg-opacity-50 hover:bg-opacity-75 rounded-full w-10 h-10 flex items-center justify-center">
                    &#10095;
                </button>
                
                <!-- Image counter -->
                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 text-white bg-black bg-opacity-50 px-3 py-1 rounded-full text-sm">
                    <span id="currentImageIndex">1</span> / <span id="totalImages">6</span>
                </div>
            </div>
            
            <!-- Thumbnails -->
            <div class="mt-4 flex justify-center gap-2 overflow-x-auto py-2">
                <div class="flex space-x-2">
                    <!-- Thumbnails will be generated by JavaScript -->
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Sample image data - in a real application, this would come from your database
    const imageGalleries = {
        001: [
            'https://i.postimg.cc/3JQxfX9p/image.png',
            'https://i.postimg.cc/SK6r87Zr/image.png',
            'https://i.postimg.cc/fyJmHxv1/image.png',
            'https://i.postimg.cc/h46C7rgk/image.png',
            'https://i.postimg.cc/R0gdC1Xb/image.png',
            'https://i.postimg.cc/027CK1VS/image.png'
        ]
    };
    
    let currentGallery = [];
    let currentImageIdx = 0;
    
    function openImageGallery(productId) {
        if (imageGalleries[productId]) {
            currentGallery = imageGalleries[productId];
            currentImageIdx = 0;
            showImage(currentImageIdx);
            
            // Generate thumbnails
            generateThumbnails();
            
            // Show the modal
            document.getElementById('imageGalleryModal').classList.remove('hidden');
            
            // Prevent body scrolling
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeImageGallery() {
        // Hide the modal
        document.getElementById('imageGalleryModal').classList.add('hidden');
        
        // Restore body scrolling
        document.body.style.overflow = 'auto';
    }
    
    function showImage(index) {
        if (currentGallery.length === 0) return;
        
        const mainImage = document.getElementById('galleryMainImage');
        mainImage.src = currentGallery[index];
        
        // Update counter
        document.getElementById('currentImageIndex').textContent = index + 1;
        document.getElementById('totalImages').textContent = currentGallery.length;
        
        // Update active thumbnail
        document.querySelectorAll('.gallery-thumbnail').forEach((thumb, idx) => {
            if (idx === index) {
                thumb.classList.add('border-2', 'border-white');
            } else {
                thumb.classList.remove('border-2', 'border-white');
            }
        });
    }
    
    function nextImage() {
        if (currentGallery.length === 0) return;
        
        currentImageIdx = (currentImageIdx + 1) % currentGallery.length;
        showImage(currentImageIdx);
    }
    
    function prevImage() {
        if (currentGallery.length === 0) return;
        
        currentImageIdx = (currentImageIdx - 1 + currentGallery.length) % currentGallery.length;
        showImage(currentImageIdx);
    }
    
    function generateThumbnails() {
        const thumbnailsContainer = document.querySelector('#imageGalleryModal .flex.space-x-2');
        thumbnailsContainer.innerHTML = '';
        
        currentGallery.forEach((imgSrc, index) => {
            const thumb = document.createElement('div');
            thumb.className = 'gallery-thumbnail cursor-pointer rounded-lg overflow-hidden border border-gray-600 transition-all duration-200';
            thumb.innerHTML = `<img src="${imgSrc}" class="w-16 h-16 object-cover" onclick="showImage(${index})">`;
            
            if (index === 0) {
                thumb.classList.add('border-2', 'border-white');
            }
            
            thumbnailsContainer.appendChild(thumb);
        });
    }
    
    // Close modal when clicking outside the image
    document.getElementById('imageGalleryModal').addEventListener('click', function(e) {
        if (e.target.id === 'imageGalleryModal') {
            closeImageGallery();
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageGallery();
        }
        
        // Navigation with arrow keys
        if (e.key === 'ArrowRight') {
            nextImage();
        } else if (e.key === 'ArrowLeft') {
            prevImage();
        }
    });
    
    // Preload images for better user experience
    function preloadGalleryImages() {
        Object.values(imageGalleries).forEach(gallery => {
            gallery.forEach(src => {
                const img = new Image();
                img.src = src;
            });
        });
    }
    
    // Preload images when page loads
    window.addEventListener('load', preloadGalleryImages);
    </script>
    
    <style>
    .gallery-thumbnail:hover {
        transform: scale(1.05);
    }
    
    .gallery-thumbnail img {
        transition: transform 0.2s ease;
    }
    
    .gallery-thumbnail:hover img {
        transform: scale(1.1);
    }
    </style>
    
        </div>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>