<div class="ant-pro-auth select-none">
    <div class="ant-pro-auth-visual">
        <img src="/<?= __IMG__ ?>/svg/log-in-girl.svg" alt="<?=$TD->Setting('name-site')?> Banner" width="640" height="520">
    </div>
    <div class="ant-pro-auth-panel w-auth-cover">
        <div class="ant-pro-auth-card">
            <div class="flex items-center justify-between">
                <a href="<?=Redirect::Login()?>" class="text-muted-400 hover:text-primary-500 text-sm font-medium transition-colors duration-300">
                    <i class="ri-arrow-left-line me-1"></i>Về đăng nhập
                </a>
                <label class="nui-theme-toggle" for="theme-toggle-input">
                    <input type="checkbox" class="nui-theme-toggle-input" id="theme-toggle-input">
                    <span class="nui-theme-toggle-inner">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="nui-sun"><g fill="currentColor" stroke="currentColor" class="stroke-2"><circle cx="12" cy="12" r="5"></circle><path d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72 1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"></path></g></svg>
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="nui-moon"><path fill="currentColor" stroke="currentColor" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" class="stroke-2"></path></svg>
                    </span>
                </label>
            </div>

            <h2 class="nui-heading nui-heading-2xl nui-weight-semibold mt-6">Tạo tài khoản mới</h2>
            <p class="text-muted-400 mt-2 mb-6 text-sm">Giao diện mới đồng bộ, toàn bộ xử lý đăng ký vẫn giữ nguyên.</p>

            <form class="user-auth-register novalidate space-y-4">
                <input type="hidden" name="auth" value="user-auth-register">

                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                    <label class="nui-input-label" for="email">Địa chỉ email</label>
                    <div class="nui-input-outer">
                        <input type="email" class="nui-input !ps-12" placeholder="Nhập địa chỉ email" name="email" autofocus data-field="Email" required>
                        <div class="h-12 w-12 nui-input-icon"><i class="ri-mail-line"></i></div>
                    </div>
                </div>

                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                    <label class="nui-input-label" for="username">Tài khoản</label>
                    <div class="nui-input-outer">
                        <input type="text" class="nui-input !ps-12 is-tk" placeholder="Nhập tên tài khoản" name="username" minlength="6" maxlength="27" data-field="Tài Khoản" required>
                        <div class="h-12 w-12 nui-input-icon"><i class="ri-user-3-line"></i></div>
                    </div>
                </div>

                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                    <label class="nui-input-label nui-input-eye" for="password">Mật khẩu</label>
                    <div class="nui-input-outer">
                        <input type="password" class="nui-input !ps-12 is-pw" placeholder="••••••••••" name="password" minlength="6" maxlength="27" data-field="Mật Khẩu" required>
                        <div class="h-12 w-12 nui-input-icon"><i class="ri-lock-2-line"></i></div>
                        <button class="wt-pw-eye leading-0 text-muted-400 nui-focus absolute right-0 top-0 flex size-10 items-center justify-center text-center text-xl" type="button" tabindex="0" data-nui-tooltip="Hiện mật khẩu">
                            <i class="ri-eye-line"></i>
                        </button>
                    </div>
                </div>

                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                    <label class="nui-input-label nui-input-eye" for="repeat-password">Nhập lại mật khẩu</label>
                    <div class="nui-input-outer">
                        <input type="password" class="nui-input !ps-12 is-pw" minlength="6" maxlength="27" placeholder="••••••••••" name="repeat-password" data-field="Nhập Lại Mật Khẩu" required>
                        <div class="h-12 w-12 nui-input-icon"><i class="ri-lock-password-line"></i></div>
                        <button class="wt-pw-eye leading-0 text-muted-400 nui-focus absolute right-0 top-0 flex size-10 items-center justify-center text-center text-xl" type="button" tabindex="0" data-nui-tooltip="Hiện mật khẩu">
                            <i class="ri-eye-line"></i>
                        </button>
                    </div>
                </div>

                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                    <div class="nui-input-outer">
                        <div class="flex w-full items-center gap-3 text-start ws-captcha"></div>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" name="terms">
                    <span>Tôi đồng ý với Chính sách & Điều khoản</span>
                </label>

                <button type="submit" class="nui-button nui-button-md nui-button-rounded-lg nui-button-solid nui-button-primary !h-11 w-full">
                    <i class="ri-user-add-line me-2"></i> Đăng ký
                </button>
            </form>

            <p class="text-muted-400 mt-5 flex justify-between text-xs">
                <span>Đã có tài khoản?</span>
                <a href="<?=Redirect::Login()?>" class="text-primary-600 hover:text-primary-500 font-medium">Đăng nhập ngay</a>
            </p>
        </div>
    </div>
</div>