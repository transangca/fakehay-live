
<?php require $_SERVER['DOCUMENT_ROOT'].'/include/head.php';?>
<?php require $_SERVER['DOCUMENT_ROOT'].'/include/nav.php';?>
</head>
</div>
    
<script>
document.addEventListener("DOMContentLoaded", function() {
  if (!sessionStorage.getItem("popupShown")) {
    document.getElementById("overlay").style.display = "flex";
  }
});
function closePopup() {
  document.getElementById("overlay").style.display = "none";
  sessionStorage.setItem("popupShown", "true");
}
</script>
<!--POPUP BANNER -->
<!--
<div class="popup-banner" id="popupBanner">
  <div class="popup-content">
    <img src="https://i.postimg.cc/GtV8swWf/6210871461816681344-removebg-preview.png" alt="Avatar" class="popup-avatar">
    <div class="popup-text">
      <p>
        <strong>CSKH</strong> 
        Telegram <a href="https://t.me/OkBill_Support" target="_blank"><b>@OkBill_Support</b></a> - Hỗ trợ 08:00 - 00:00.
      </p>
      <span class="popup-subtitle">OkBill.Org luôn trỏ đến tên miền mới nhất !</span>
    </div>
    <button class="popup-close" onclick="document.getElementById('popupBanner').style.display='none'">×</button>
  </div>
</div>
-->
<style>
.popup-banner {
  position: fixed;
  bottom: 20px;
  left: 20px;
  right: 20px;
  max-width: 500px;
  margin: auto;
  z-index: 9999;
  background: #0c1121;
  color: #ffffff;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.3);
  font-family: Arial, sans-serif;
  padding: 12px;
  animation: slideUp 0.5s ease;
}

.popup-content {
  display: flex;
  align-items: center;
  gap: 12px;
  position: relative;
}

.popup-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  flex-shrink: 0;
}

.popup-text p {
  margin: 0;
  font-size: 14px;
  line-height: 1.4;
  color: #ffffff;
}

.popup-text a {
  color: #4ea5ff;
  text-decoration: underline;
}

.popup-subtitle {
  display: block;
  font-size: 12px;
  color: #cccccc;
}

.popup-close {
  position: absolute;
  top: 0;
  right: 0;
  background: transparent;
  border: none;
  color: #999999;
  font-size: 18px;
  cursor: pointer;
  padding: 5px 10px;
}

@keyframes slideUp {
  from {
    transform: translateY(50%);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

@media screen and (max-width: 600px) {
  .popup-content {
    flex-direction: column;
    align-items: flex-start;
  }

  .popup-avatar {
    display: none;
  }

  .popup-close {
    top: 5px;
    right: 5px;
  }
}
</style>
<!--POPUP BANNER -->
        <!-- <div class="container xlol hidden md:block">-->
        <!--    <div class="ltablet:grid-cols-3 sm:grid-cols-2 lg:grid-cols-5 mt-6" id="list-bank-home">-->
        <!--    -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/mbbank2.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/vietcombank.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/techcombank.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/acb.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/vietinbank.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/msb.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/agribank.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="/public/src/vtd/img/icon/bank/zalopay.png" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--        <div class="">-->
        <!--            <img src="https://cdn.pixabay.com/animation/2022/07/29/03/42/03-42-05-37_512.gif" class="banks" alt="">-->
        <!--        </div>-->
        <!--        -->
        <!--    </div>-->
        <!--</div> -->
    </br>
        <div class="grid grid-cols-12 gap-8 mt-6">
            <div class="ltablet:col-span-8 col-span-12 lg:col-span-8">
                <div class="nui-card nui-card-rounded-sm nui-card-default p-6 shadow-lg border-none">
                    <div class="mb-8 flex items-center justify-between">
                        <h3
                            class="nui-heading nui-heading-md nui-weight-semibold nui-lead-tight text-muted-800 dark:text-white">
                            <span>Tạo Bill Chuyển Khoản</span>
                        </h3>
                    </div>
                    <div class="ltablet:grid-cols-3 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/mbbank2.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill MBBank</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-mb">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/mb-bank"
                                                data-nui-tooltip="Tới trang Tạo Bill MBBank">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/vietcombank.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill Vietcombank</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-vcb">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/vietcombank"
                                                data-nui-tooltip="Tới trang Tạo Bill Vietcombank">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/techcombank.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill Techcombank</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-tcb">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/techcombank"
                                                data-nui-tooltip="Tới trang Tạo Bill Techcombank">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/acb.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill ACB</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-acb">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/acb"
                                                data-nui-tooltip="Tới trang Tạo Bill ACB">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/vietinbank.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill Vietinbank</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-ctg">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/vietinbank"
                                                data-nui-tooltip="Tới trang Tạo Bill Vietinbank">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/msb.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill MSB</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-msb">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/msb"
                                                data-nui-tooltip="Tới trang Tạo Bill MSB">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/agribank.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill Agribank</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-agribank">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/agribank"
                                                data-nui-tooltip="Tới trang Tạo Bill Agribank">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="/public/src/vtd/img/icon/bank/zalopay.png"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" >
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Tạo Bill Zalopay</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-zalopay">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill/zalopay"
                                                data-nui-tooltip="Tới trang Tạo Bill Zalopay">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="nui-card nui-card-rounded-lg nui-card-default p-3 inline-block">
                            <div class="flex w-full items-center gap-2">
                                <div class="nui-avatar nui-avatar-md">
                                    <div class="nui-avatar-inner">
                                        <img src="https://cdn.pixabay.com/animation/2022/07/29/03/42/03-42-05-37_512.gif"
                                            class="nui-avatar-img nui-avatar-rounded-full pointer-events-none" style="border-radius:50%;">
                                    </div>
                                </div>
                                <div>
                                    <p class="nui-heading nui-heading-sm nui-weight-medium nui-lead-normal text-muted-800 dark:text-muted-100"
                                        tag="h3">Ngân hàng khác</p>
                                    <div class="flex items-center justify-center gap-6 sm:justify-start sm:gap-0">
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0 text-red-500">
                                            <svg class="icon size-3" width="1em" height="1em"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                                            </svg>
                                            <span>Hot</span>
                                        </div>
                                        <div class="hidden px-2 sm:block">
                                            <span>·</span>
                                        </div>
                                        <div
                                            class="text-muted-400 mt-3 flex items-center gap-1 text-left text-xs sm:mt-0">
                                            <svg class="icon size-3" width="1em" height="1em" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m16 10 3-3m0 0-3-3m3 3H5v3m3 4-3 3m0 0 3 3m-3-3h14v-3" />
                                            </svg>
                                            <span class="font-bold" id="stats-tpbank">Truy cập ngay</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <div class="nui-dropdown z-20">
                                        <div class="nui-menu">
                                            <a class="nui-context-button nui-focus" href="/fake-bill-chuyen-khoan"
                                                data-nui-tooltip="Tới trang Ngân hàng khác">
                                                <span class="nui-context-button-inner">
                                                    <svg class="icon nui-context-icon" aria-hidden="true"
                                                        xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                        fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
                                                            d="M19 12H5m14 0-4 4m4-4-4-4" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                            </div>
                </div>
            </div>
            <div class="ptablet:col-span-6 ltablet:col-span-4 col-span-12 lg:col-span-4">
                <div class="nui-card nui-card-rounded-sm nui-card-default p-5 shadow-lg border-none">
                    <div class="mb-8 flex items-center justify-between">
                        <h3
                            class="nui-heading nui-heading-md nui-weight-semibold nui-lead-tight text-muted-800 dark:text-white">
                            <span>Tạo Giấy Tờ</span>
                        </h3>
                    </div>
                    <div class="mb-2 space-y-5">
                                                <div class="flex items-center gap-3">
                            <div class="flex size-10 items-center justify-center">
                                <img src="../public/src/ntp/img/dash/CCCD.png"
                                    class="nui-avatar-img nui-avatar-rounded-full pointer-events-none">
                            </div>
                            <div>
                                <h4
                                    class="nui-heading nui-heading-sm nui-weight-light nui-lead-tight text-muted-800 dark:text-white">
                                    <span>Fake CCCD</span>
                                </h4>
                                <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                    <span class="text-muted-400"> Fake CCCD Loại 1</span>
                                </p>
                            </div>
                            <div class="ms-auto flex items-center">
                                <a href="/fake-cccd-loai-1"
                                    class="nui-button-icon nui-button-rounded-lg nui-button-medium nui-button-default scale-75"
                                    muted="">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        aria-hidden="true" role="img" class="icon size-5" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7l-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                                                <div class="flex items-center gap-3">
                            <div class="flex size-10 items-center justify-center">
                                <img src="../public/src/ntp/img/dash/CCCD.png"
                                    class="nui-avatar-img nui-avatar-rounded-full pointer-events-none">
                            </div>
                            <div>
                                <h4
                                    class="nui-heading nui-heading-sm nui-weight-light nui-lead-tight text-muted-800 dark:text-white">
                                    <span>Fake CCCD</span>
                                </h4>
                                <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                    <span class="text-muted-400"> Fake CCCD Loại 2</span>
                                </p>
                            </div>
                            <div class="ms-auto flex items-center">
                                <a href="/fake-cccd-loai-2"
                                    class="nui-button-icon nui-button-rounded-lg nui-button-medium nui-button-default scale-75"
                                    muted="">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        aria-hidden="true" role="img" class="icon size-5" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7l-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                                                <div class="flex items-center gap-3">
                            <div class="flex size-10 items-center justify-center">
                                <img src="../public/src/ntp/img/dash/CCCD.png"
                                    class="nui-avatar-img nui-avatar-rounded-full pointer-events-none">
                            </div>
                            <div>
                                <h4
                                    class="nui-heading nui-heading-sm nui-weight-light nui-lead-tight text-muted-800 dark:text-white">
                                    <span>Fake Passport</span>
                                </h4>
                                <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                    <span class="text-muted-400"> Fake Hộ Chiếu Loại 1</span>
                                </p>
                            </div>
                            <div class="ms-auto flex items-center">
                                <a href="/fake-hochieu"
                                    class="nui-button-icon nui-button-rounded-lg nui-button-medium nui-button-default scale-75"
                                    muted="">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        aria-hidden="true" role="img" class="icon size-5" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7l-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                                                <div class="flex items-center gap-3">
                            <div class="flex size-10 items-center justify-center">
                                <img src="../public/src/ntp/img/dash/CCCD.png"
                                    class="nui-avatar-img nui-avatar-rounded-full pointer-events-none">
                            </div>
                            <div>
                                <h4
                                    class="nui-heading nui-heading-sm nui-weight-light nui-lead-tight text-muted-800 dark:text-white">
                                    <span>Fake Passport</span>
                                </h4>
                                <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                    <span class="text-muted-400"> Fake Hộ Chiếu Loại 2</span>
                                </p>
                            </div>
                            <div class="ms-auto flex items-center">
                                <a href="/fake-hochieu-2"
                                    class="nui-button-icon nui-button-rounded-lg nui-button-medium nui-button-default scale-75"
                                    muted="">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        aria-hidden="true" role="img" class="icon size-5" width="1em" height="1em"
                                        viewBox="0 0 24 24">
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7l-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                                            </div>

                </div>
            </div>
            <!-- <div class="ptablet:col-span-6 ltablet:col-span-4 col-span-12 lg:col-span-6 mb-8">
                <div class="nui-card nui-card-rounded-sm nui-card-default p-5">
                    <div class="mb-8 flex items-center justify-between">
                        <h3
                            class="nui-heading nui-heading-md nui-weight-semibold nui-lead-tight text-muted-800 dark:text-white">
                        <span>Bảng Tin Mới Nhất</span>
                        </h3>
                    </div>
                                        <div class="nui-slimscroll relative w-full overflow-y-auto newfeeds">
                        <div class="space-y-4">
                                                        <div
                                class="after:border-muted-300 dark:after:border-muted-600 relative flex pb-8 after:absolute after:start-4 after:top-10 after:h-[calc(100dvh_-_36px)] after:w-px after:border-l after:content-['']">
                                <div
                                    class="border-muted-200 text-muted-400 after:border-muted-300 dark:border-muted-600 dark:bg-muted-700 dark:after:border-muted-600 relative flex size-9 items-center justify-center rounded-full border bg-white shadow-lg after:absolute after:-end-8 after:top-4 after:h-px after:w-5 after:border-t after:content-['']">
                                    <div
                                        class="relative inline-flex size-7 items-center justify-center rounded-full w-10 h-10">
                                        <img src="//i.imgur.com/BU6EAgA.png" class="max-w-full rounded-full object-cover" width="26rem" alt="">
                                    </div>
                                </div>
                                <div class="ms-10">
                                    <h6 class="font-heading text-muted-800 text-sm font-semibold dark:text-white">
                                        Thông Báo Khẩn Cấp</h6>
                                    <p class="text-muted-400 font-sans text-sm"><p><br></p></p>
                                </div>
                            </div>
                                                        <div
                                class="after:border-muted-300 dark:after:border-muted-600 relative flex pb-8 after:absolute after:start-4 after:top-10 after:h-[calc(100dvh_-_36px)] after:w-px after:border-l after:content-['']">
                                <div
                                    class="border-muted-200 text-muted-400 after:border-muted-300 dark:border-muted-600 dark:bg-muted-700 dark:after:border-muted-600 relative flex size-9 items-center justify-center rounded-full border bg-white shadow-lg after:absolute after:-end-8 after:top-4 after:h-px after:w-5 after:border-t after:content-['']">
                                    <div
                                        class="relative inline-flex size-7 items-center justify-center rounded-full w-10 h-10">
                                        <img src="//i.imgur.com/zE8lYcg.png" class="max-w-full rounded-full object-cover" width="26rem" alt="">
                                    </div>
                                </div>
                                <div class="ms-10">
                                    <h6 class="font-heading text-muted-800 text-sm font-semibold dark:text-white">
                                        Bản Cập Nhật &amp; Vá Lỗi</h6>
                                    <p class="text-muted-400 font-sans text-sm"><img src="https://i.imgur.com/Daw8j7T.gif" width="20">&ensp;Fake biến động số dư đã có mặt trên nền tảng fakebill, quý khách vui lòng kiểm tra và sử dụng.<br />
<img src="https://i.imgur.com/TB6V1ww.gif" width="20"> Trong quá trình sử dụng, quý khách gặp các vấn đề gặp lỗi hoặc cần được sự hỗ trợ, vui lòng liên hệ đến telegram của chúng tôi.<br />
<img src="https://i.imgur.com/aPDbjca.gif" width="20">&ensp;Hệ thống vẫn đang nâng cấp và thêm tính năng cho các fakebill ngân hàng. Vui lòng kiên nhẫn chờ đợi.</p>
                                </div>
                            </div>
                                                        <div
                                class="after:border-muted-300 dark:after:border-muted-600 relative flex pb-8 after:absolute after:start-4 after:top-10 after:h-[calc(100dvh_-_36px)] after:w-px after:border-l after:content-['']">
                                <div
                                    class="border-muted-200 text-muted-400 after:border-muted-300 dark:border-muted-600 dark:bg-muted-700 dark:after:border-muted-600 relative flex size-9 items-center justify-center rounded-full border bg-white shadow-lg after:absolute after:-end-8 after:top-4 after:h-px after:w-5 after:border-t after:content-['']">
                                    <div
                                        class="relative inline-flex size-7 items-center justify-center rounded-full w-10 h-10">
                                        <img src="//i.imgur.com/zE8lYcg.png" class="max-w-full rounded-full object-cover" width="26rem" alt="">
                                    </div>
                                </div>
                                <div class="ms-10">
                                    <h6 class="font-heading text-muted-800 text-sm font-semibold dark:text-white">
                                        Tin Tức #3</h6>
                                    <p class="text-muted-400 font-sans text-sm"><img src="https://i.imgur.com/aPDbjca.gif" width="20">&ensp;Đã hết thời gian khuyến mãi giảm giá các gói VIP!!!<br />
<img src="https://i.imgur.com/7MqSOai.png" width="24">Website sắp ra fake bill biến động số dư, fake cccd nên sẽ tăng giá lên để phù hợp với tính năng này.<br />
✅ Nền tảng fake bill không giới hạn số lần tạo, tự tin là những dịch vụ hàng đầu về fake bill chuyển khoản, cung cấp các app fakebill chuyên nghiệp.</p>
                                </div>
                            </div>
                                                        <div
                                class="after:border-muted-300 dark:after:border-muted-600 relative flex pb-8 after:absolute after:start-4 after:top-10 after:h-[calc(100dvh_-_36px)] after:w-px after:border-l after:content-['']">
                                <div
                                    class="border-muted-200 text-muted-400 after:border-muted-300 dark:border-muted-600 dark:bg-muted-700 dark:after:border-muted-600 relative flex size-9 items-center justify-center rounded-full border bg-white shadow-lg after:absolute after:-end-8 after:top-4 after:h-px after:w-5 after:border-t after:content-['']">
                                    <div
                                        class="relative inline-flex size-7 items-center justify-center rounded-full w-10 h-10">
                                        <img src="//i.imgur.com/zE8lYcg.png" class="max-w-full rounded-full object-cover" width="26rem" alt="">
                                    </div>
                                </div>
                                <div class="ms-10">
                                    <h6 class="font-heading text-muted-800 text-sm font-semibold dark:text-white">
                                        Siêu Giảm Giá</h6>
                                    <p class="text-muted-400 font-sans text-sm"><img src="https://i.imgur.com/stN5Rel.gif" width="20">&ensp;Nhân dịp ngày Quốc tế Bạn gái.<br />
<img src="https://i.imgur.com/fmCupKL.png" width="15">&ensp;Chúng tôi hạ giá gói VIP1 xuống chỉ còn 7k, gói VIP2 chỉ còn 299k, đặc biệt gói VIP3 chỉ còn 999k.<br />
👉&ensp;Nhanh tay nhấn vào <a href="/thue-goi">Thuê Gói VIP</a> để mua ngay trong hôm nay, áp dụng giảm giá kể từ ngày 01/08 đến cuối ngày 02/08.</p>
                                </div>
                            </div>
                                                        <div
                                class="after:border-muted-300 dark:after:border-muted-600 relative flex pb-8 after:absolute after:start-4 after:top-10 after:h-[calc(100dvh_-_36px)] after:w-px after:border-l after:content-['']">
                                <div
                                    class="border-muted-200 text-muted-400 after:border-muted-300 dark:border-muted-600 dark:bg-muted-700 dark:after:border-muted-600 relative flex size-9 items-center justify-center rounded-full border bg-white shadow-lg after:absolute after:-end-8 after:top-4 after:h-px after:w-5 after:border-t after:content-['']">
                                    <div
                                        class="relative inline-flex size-7 items-center justify-center rounded-full w-10 h-10">
                                        <img src="//i.imgur.com/BU6EAgA.png" class="max-w-full rounded-full object-cover" width="26rem" alt="">
                                    </div>
                                </div>
                                <div class="ms-10">
                                    <h6 class="font-heading text-muted-800 text-sm font-semibold dark:text-white">
                                        Thông Báo Khẩn Cấp</h6>
                                    <p class="text-muted-400 font-sans text-sm"><img src="https://imgur.com/a54JAh8.gif" width="20">&ensp;Kính Chào Khách Hàng,<br />
<br />
🌪 Hệ thống chúng tôi gặp sự cố không mong muốn, có những tài khoản đã nạp mà bị reset số dư về 0đ hoặc tổng nạp bị reset về 0đ hãy chụp ảnh tài khoản trên web + bill chuyển tiền để admin check và hoàn lại tiền trong web về như<br />
                                            cũ.<br />
<br />
<img src="https://imgur.com/Rs7xac5.gif" width="20">&ensp;Đối với các trường hợp nạp mà chưa được cộng tiền vui lòng kiểm tra xem đã ghi nội dung hay chưa, và có đúng hay không, nếu đã đúng nd mà chưa được cộng tiền hãy gửi bill cho admin.<br />
<br />
 <a href="https://t.me/BILLVIET88" target="_blank">https://t.me/BILLVIET88</a></p>
                                </div>
                            </div>
                                                        <div
                                class="after:border-muted-300 dark:after:border-muted-600 relative flex pb-8 after:absolute after:start-4 after:top-10 after:h-[calc(100dvh_-_36px)] after:w-px after:border-l after:content-['']">
                                <div
                                    class="border-muted-200 text-muted-400 after:border-muted-300 dark:border-muted-600 dark:bg-muted-700 dark:after:border-muted-600 relative flex size-9 items-center justify-center rounded-full border bg-white shadow-lg after:absolute after:-end-8 after:top-4 after:h-px after:w-5 after:border-t after:content-['']">
                                    <div
                                        class="relative inline-flex size-7 items-center justify-center rounded-full w-10 h-10">
                                        <img src="//i.imgur.com/zE8lYcg.png" class="max-w-full rounded-full object-cover" width="26rem" alt="">
                                    </div>
                                </div>
                                <div class="ms-10">
                                    <h6 class="font-heading text-muted-800 text-sm font-semibold dark:text-white">
                                        Tin Tức #2</h6>
                                    <p class="text-muted-400 font-sans text-sm">➡️ Cực hot, siêu giảm giá cho tất cả các gói thành viên VIP <img src="https://i.imgur.com/qvSmhvo.png" width="20">.<br />
🙅 Còn chần chờ gì nữa mà không nâng cấp ngay, tạo bill không có watermark và không giới hạn lần tạo bill.  <br />
<img src="https://imgur.com/XnaqI6Z.png" width="20"> Hiệu lực áp dụng cho cuối tháng này, hãy nhanh tay thuê ngay kẻo bỏ lỡ !!!.</p>
                                </div>
                            </div>
                                                        <div
                                class="after:border-muted-300 dark:after:border-muted-600 relative flex pb-8 after:absolute after:start-4 after:top-10 after:h-[calc(100dvh_-_36px)] after:w-px after:border-l after:content-['']">
                                <div
                                    class="border-muted-200 text-muted-400 after:border-muted-300 dark:border-muted-600 dark:bg-muted-700 dark:after:border-muted-600 relative flex size-9 items-center justify-center rounded-full border bg-white shadow-lg after:absolute after:-end-8 after:top-4 after:h-px after:w-5 after:border-t after:content-['']">
                                    <div
                                        class="relative inline-flex size-7 items-center justify-center rounded-full w-10 h-10">
                                        <img src="//i.imgur.com/zE8lYcg.png" class="max-w-full rounded-full object-cover" width="26rem" alt="">
                                    </div>
                                </div>
                                <div class="ms-10">
                                    <h6 class="font-heading text-muted-800 text-sm font-semibold dark:text-white">
                                        Tin Tức #1</h6>
                                    <p class="text-muted-400 font-sans text-sm"><img src="https://imgur.com/JS3Z97t.gif" width="20"> Khi quý khách nạp&nbsp;tiền, vui lòng ghi đầy đủ nội dung bank trước khi chuyển, và hãy luôn đọc và&nbsp;để ý các lưu ý mà chúng tôi đã ghi rõ.<img src="https://imgur.com/Sd4JMGu.gif" width="20"> Chúng tôi có bán&nbsp;code fakebill này với giá siêu rẻ cho các khách hàng kinh doanh, mọi chi tiết xin vui lòng liên hệ đến chúng tôi.<br>Tag: fakebill, web fakebill, fake bdsd, web fake cccd, fake cccd, fakebil thanhdieu, fake bill miễn phí</p>
                                </div>
                            </div>
                                                    </div>
                    </div>
                                    </div>
            </div> -->
        </div>

</br>
        <div class="grid gap-6 sm:grid-cols-4 py-5">
            <div class="relative">
                <div class="nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
                    <div class="flex flex-col">
                        <div class="nui-avatar nui-avatar-xl mx-auto mb-4">
                            <div class="nui-avatar-inner">
                                <img src="/public/src/vtd/img/icon/front-pages/an-toan.png"
                                    class="nui-avatar-img pointer-events-none">
                            </div>
                        </div>
                        <div class="text-center">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                <span>Độ An Toàn Cao</span>
                            </h4>
                            <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                <span class="text-muted-400 fs-13px">Chúng tôi tự hào là một trong những dịch vụ an toàn
                                    nhất hiện có.</span>
                            </p>

                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
                    <div class="flex flex-col">
                        <div class="nui-avatar nui-avatar-xl mx-auto mb-4">
                            <div class="nui-avatar-inner">
                                <img src="/public/src/vtd/img/icon/front-pages/uy-tin.png"
                                    class="nui-avatar-img pointer-events-none">
                            </div>
                        </div>
                        <div class="text-center">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                <span>Dịch Vụ Uy Tín</span>
                            </h4>
                            <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                <span class="text-muted-400 fs-13px">Châm ngôn của nền tảng chúng tôi là luôn đặt uy tín
                                    lên hàng đầu.</span>
                            </p>

                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
                    <div class="flex flex-col">
                        <div class="nui-avatar nui-avatar-xl mx-auto mb-4">
                            <div class="nui-avatar-inner">
                                <img src="/public/src/vtd/img/icon/front-pages/toc-do.png"
                                    class="nui-avatar-img pointer-events-none">
                            </div>
                        </div>
                        <div class="text-center">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                <span>Xử Lý Nhanh</span>
                            </h4>
                            <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                <span class="text-muted-400 fs-13px">Với hệ thống hoàn toàn tự động, đảm bảo tốc độ xử
                                    lý tốc độ cao.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
                    <div class="flex flex-col">
                        <div class="nui-avatar nui-avatar-xl mx-auto mb-4">
                            <div class="nui-avatar-inner">
                                <img src="/public/src/vtd/img/icon/front-pages/ho-tro.png" class="nui-avatar-img">
                            </div>
                        </div>
                        <div class="text-center">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                <span>Hỗ Trợ 24/7</span>
                            </h4>
                            <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal">
                                <span class="text-muted-400 fs-13px">Đội ngũ nhân viên hỗ trợ online mọi lúc, mọi nơi
                                    24/7 kể cả ngày lễ.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                <div class="nui-card nui-card-rounded-sm nui-card-default p-6 shadow-lg border-none bg-gradient-to-r from-primary-500 to-primary-600">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <h2 class="text-1xl font-bold text-primary-600 mb-2">Về chúng tôi</h2>
                <small>
                <p class="text-primary-100"><i class="fa fa-refresh fa-spin" aria-hidden="true">
                    
                </i> Tổng khách hàng: <a href="javascript:;" data-target-href-open="#" class="text-primary-600"><b><?= number_format(FormatNumber::TD($totals->Users()) + 27425) ?></b></a> members.</p>
                <p class="text-primary-100">
  <i class="fa fa-globe" aria-hidden="true"></i> IP khách hàng:
    <b><span id="ip-address" style="vertical-align:middle;">Đang tải...</span></a></b></span>| Username: <b><?=$taikhoan?? 'Khách Hàng'?></b></p>

<script>
fetch('https://ipwho.is/')
  .then(res => res.json())
  .then(data => {
    document.getElementById('ip-address').textContent = data.ip;
    document.getElementById('flag').src = data.flag.img;
  })
  .catch(() => {
    document.getElementById('ip-address').textContent = 'Không xác định';
  });
</script>

                <p class="text-primary-100"><i class="fa fa-shield" aria-hidden="true"></i> Giám sát bởi: <a href="javascript:;" data-target-href-open="https://t.me/sangsaigonchoi" class="text-primary-600"><b>CÔNG TY TNHH FAKEHAY </a></b></p>
                <p class="text-primary-100"><i class="fa fa-shield" aria-hidden="true"></i> Miễn trừ trách nhiệm: <b>Chỉ hoạt động phục vụ mục đích quảng cáo - không nhằm vi phạm pháp luật !</b> </p>
                <p class="text-primary-100"><i class="fa fa-shield" aria-hidden="true"></i> Đã hoạt động: <b id="uptime">Loading...</b> </p>
            </br>
                <p class="text-primary-100"><i class="fa fa-server" aria-hidden="true"></i> Chịu trách nhiệm quản lý: <b>FAKEHAY COMPANY LIMITED - MST: 0110317909</b></p>
                <p class="text-primary-100"><i class="fa fa-map-marker" aria-hidden="true"></i> Trụ sở Cambodia: <b>Tập đoàn OKVIP - Buon, សង្កាត់៤, Kâm Póng Sao, Sihanoukville</b> </p
                                <p class="text-primary-100"><i class="fa fa-map-marker" aria-hidden="true"></i> Văn phòng Việt Nam: <b>No. 5 Công trường Mê Linh, Bến Nghé, Quận 1, Thành phố Hồ Chí Minh, Việt Nam</b> </p>
                </small>
                </div>
            <div class="hidden lg:flex items-center justify-center">
                <div class="w-32 h-32 bg-white/10 rounded-full flex items-center justify-center">
                   <img src="https://rapidapi.com/hub/_next/image?url=https%3A%2F%2Frapidapi.com%2Frapid-assets%2Fuser-settings%2F10950500%2F6f279b8a-e093-430c-8490-9ebb45440378ok_banner.png&w=3840&q=75" class="w-full">
                </div>
            </div>
            </div>
        </div>
    </div>

        <!-- <div class="fixed inset-x-0 bottom-6 z-40 mx-auto w-full max-w-[350px]">
            <div
                class="nui-card nui-card-rounded-sm nui-card-default shadow-muted-300/30 dark:shadow-muted-800/30 flex items-center justify-between gap-2 rounded-2xl p-4 shadow-xl">
                <a class="nui-button nui-button-md nui-button-rounded-sm nui-button-solid nui-button-default"
                    href="/thue-goi">
                    <span>
                        <i class="ri-arrow-left-s-line"></i> Thuê Gói VIP </span>
                </a>
                <a class="nui-button nui-button-md nui-button-rounded-sm nui-button-solid nui-button-primary"
                    href="/nap-tien/chuyen-khoan">
                    <span>Nạp Tiền Ngay <i class="ri-arrow-right-s-line"></i>
                    </span>
                </a>
            </div>
        </div> -->
</main>
  <script>
    // Ngày website bắt đầu hoạt động (thay đổi theo thực tế của bạn)
    const launchDate = new Date("2024-11-07T00:00:00");

    function updateUptime() {
      const now = new Date();
      let diffMs = now - launchDate;

      const seconds = Math.floor(diffMs / 1000) % 60;
      const minutes = Math.floor(diffMs / (1000 * 60)) % 60;
      const hours = Math.floor(diffMs / (1000 * 60 * 60)) % 24;
      const days = Math.floor(diffMs / (1000 * 60 * 60 * 24));

      // Cập nhật nội dung
      document.getElementById("uptime").textContent = 
        `${days} ngày, ${hours} giờ, ${minutes} phút, ${seconds} giây`;
    }

    // Cập nhật ngay và lặp lại mỗi giây
    updateUptime();
    setInterval(updateUptime, 1000);
  </script>
<script>
(function(){
  const slidesEl = document.getElementById('slides');
  const bannerEl = document.getElementById('banner');
  const prevBtn = document.getElementById('prev');
  const nextBtn = document.getElementById('next');
  const dotsEl = document.getElementById('dots');
  const slideEls = Array.from(slidesEl.children);
  const total = slideEls.length;

  let index = 0;
  let interval = null;
  const AUTO_MS = 3500;

  // tạo dots
  for (let i = 0; i < total; i++) {
    const b = document.createElement('button');
    b.className = 'dot';
    b.type = 'button';
    b.addEventListener('click', () => goTo(i));
    dotsEl.appendChild(b);
  }

  function update() {
    slidesEl.style.transform = `translateX(-${index * 100}%)`;
    [...dotsEl.children].forEach((d, i) => d.setAttribute('aria-current', i === index ? 'true' : 'false'));
  }

  function goTo(i) { index = (i + total) % total; update(); }
  function next() { goTo(index + 1); }
  function prev() { goTo(index - 1); }

  prevBtn.addEventListener('click', prev);
  nextBtn.addEventListener('click', next);

  bannerEl.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') next();
    else if (e.key === 'ArrowLeft') prev();
  });
  bannerEl.tabIndex = 0;

  function start() { if (!interval) interval = setInterval(next, AUTO_MS); }
  function stop() { clearInterval(interval); interval = null; }
  start();

  bannerEl.addEventListener('mouseenter', stop);
  bannerEl.addEventListener('mouseleave', start);

  // --- Swipe trên mobile ---
  let startX = 0;
  let isDown = false;
  const threshold = 50; // khoảng cách phải kéo mới tính là swipe

  bannerEl.addEventListener('touchstart', (e) => {
    startX = e.touches[0].clientX;
    isDown = true;
    stop();
  });

  bannerEl.addEventListener('touchmove', (e) => {
    if (!isDown) return;
    const dx = e.touches[0].clientX - startX;
    // bạn có thể thêm hiệu ứng kéo trực tiếp nếu muốn
  });

  bannerEl.addEventListener('touchend', (e) => {
    if (!isDown) return;
    const dx = e.changedTouches[0].clientX - startX;
    if (dx > threshold) prev();
    else if (dx < -threshold) next();
    isDown = false;
    start();
  });

  // khởi tạo dots ban đầu
  update();
})();
</script>
<!--
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>swal ( "Thông Báo!" ,  "Tham Gia Kênh Telegram: @OkBill_Org" ,  "info" )</script>
-->
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php');?>