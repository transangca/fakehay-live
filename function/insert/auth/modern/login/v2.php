<div class="ant-pro-auth select-none">
    <div class="ant-pro-auth-visual">
        <img src="/<?= __IMG__ ?>/svg/log-in-girl.svg" alt="<?=$TD->Setting('name-site')?> Banner" width="640" height="520">
    </div>
    <div class="ant-pro-auth-panel w-auth-cover">
        <div class="ant-pro-auth-card">
            <div class="flex items-center justify-between">
                <a href="/trang-chu" class="text-muted-400 hover:text-primary-500 text-sm font-medium transition-colors duration-300">
                    <i class="ri-arrow-left-line me-1"></i>Về trang chủ
                </a>
                <label class="nui-theme-toggle" for="theme-toggle-input">
                    <input type="checkbox" class="nui-theme-toggle-input" id="theme-toggle-input">
                    <span class="nui-theme-toggle-inner">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="nui-sun"><g fill="currentColor" stroke="currentColor" class="stroke-2"><circle cx="12" cy="12" r="5"></circle><path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72 1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"></path></g></svg>
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="nui-moon"><path fill="currentColor" stroke="currentColor" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" class="stroke-2"></path></svg>
                    </span>
                </label>
            </div>
            <h2 class="nui-heading nui-heading-2xl nui-weight-semibold mt-6">Đăng nhập hệ thống</h2>
            <p class="text-muted-400 mt-2 mb-6 text-sm">Phong cách Ant Pro, xử lý giữ nguyên backend hiện tại.</p>

            <form class="user-auth-login novalidate space-y-4">
                <input type="hidden" name="auth" value="user-auth-login">
                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-lg">
                    <label class="nui-input-label" for="username">Tài khoản</label>
                    <div class="nui-input-outer">
                        <input type="text" autofocus class="nui-input !ps-12" placeholder="Nhập email hoặc tài khoản" name="username" minlength="6" maxlength="27" data-field="Tài Khoản" required>
                        <div class="h-12 w-12 nui-input-icon"><i class="ri-user-3-line"></i></div>
                    </div>
                </div>
                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-lg">
                    <label class="nui-input-label" for="password">Mật khẩu</label>
                    <div class="nui-input-outer">
                        <input type="password" class="nui-input !ps-12" placeholder="••••••••••" name="password" minlength="6" maxlength="27" data-field="Mật Khẩu" required>
                        <div class="h-12 w-12 nui-input-icon"><i class="ri-lock-2-line"></i></div>
                        <button class="wt-pw-eye leading-0 text-muted-400 nui-focus absolute right-0 top-0 flex size-10 items-center justify-center text-center text-xl" type="button" tabindex="0" data-nui-tooltip="Hiện mật khẩu">
                            <i class="ri-eye-line"></i>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" id="remember-me" name="remember-me">
                        <span>Lưu đăng nhập</span>
                    </label>
                    <a href="recover-password" class="text-primary-600 hover:text-primary-500">Quên mật khẩu?</a>
                </div>
                <button type="submit" class="nui-button nui-button-md nui-button-rounded-lg nui-button-solid nui-button-primary !h-11 w-full">
                    <i class="ri-arrow-right-line me-2"></i> Đăng nhập
                </button>
            </form>

            <p class="text-muted-400 mt-5 flex justify-between text-xs">
                <span>Chưa có tài khoản?</span>
                <a href="<?=Redirect::Register()?>" class="text-primary-600 hover:text-primary-500 font-medium">Đăng ký ngay</a>
            </p>
        </div>
    </div>
</div>