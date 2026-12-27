<?php $options_header = ['title' => 'Chính Sách Và Điều Khoản']; ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/head.php'); ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/nav.php'); ?>
    <main>
  <div class="w-full pb-10">

    <!-- Nội dung -->
    <section id="noidung" class="mt-8 px-4 sm:px-6">
      <div class="mx-auto w-full max-w-6xl">
        <!-- Intro note -->
        <div class="nui-card nui-card-rounded-md nui-card-default border-none shadow-lg p-5 sm:p-6 mb-6">
          <div class="flex items-start gap-4">
            <div class="shrink-0 size-10 rounded-lg bg-primary/10 dark:bg-primary/20 flex items-center justify-center">
              <svg class="size-5 text-primary-600 dark:text-primary-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 3l9 4.5v9L12 21 3 16.5v-9L12 3z" stroke="currentColor" stroke-width="1.5"/>
                <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
            </div>
            <div>
              <h3 class="nui-heading nui-heading-lg nui-weight-medium text-muted-900 dark:text-muted-100">
                Cam kết minh bạch &amp; bảo vệ người dùng
              </h3>
              <p class="nui-paragraph nui-paragraph-sm text-muted-600 dark:text-muted-400 mt-1">
                <b>OKBILL.ORG - Liên Minh Tập Đoàn Game Bài Giải Trí OkVip.</b>
              <p class="nui-paragraph nui-paragraph-sm text-muted-600 dark:text-muted-400 mt-1">
                Trang này nêu rõ quyền, nghĩa vụ và các nguyên tắc sử dụng dịch vụ. Việc tiếp tục sử dụng đồng nghĩa với việc bạn đồng ý toàn bộ nội dung dưới đây.
              </p>
            </div>
          </div>
        </div>

        <!-- 2 cột: Chính sách & Điều khoản -->
        <div class="grid grid-cols-1 gap-6 ltablet:grid-cols-2 lg:grid-cols-2">
          <!-- Chính sách -->
          <div class="nui-card nui-card-rounded-md nui-card-default border-none shadow-lg p-5 sm:p-6">
            <h3 class="nui-heading nui-heading-xl nui-weight-medium text-muted-900 dark:text-muted-100 mb-3">
              Chính sách
            </h3>
            <ul class="space-y-3 text-muted-600 dark:text-muted-400 nui-paragraph nui-paragraph-sm">
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-primary-500"></span>
                <span>Người dùng chịu trách nhiệm tuân thủ pháp luật hiện hành. Dịch vụ không khuyến khích, không chịu trách nhiệm cho mọi hành vi sử dụng trái quy định pháp luật Việt Nam.</span>
              </li>
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-primary-500"></span>
                <span>Dịch vụ được cung cấp cho các mục đích hợp pháp: quảng cáo, seeding, học tập, tham khảo… theo đúng thỏa thuận và chính sách.</span>
              </li>
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-primary-500"></span>
                <span>Hạ tầng máy chủ phân bổ tại khu vực Châu Á – Thái Bình Dương, không nhắm mục tiêu đến riêng một quốc gia cụ thể.</span>
              </li>
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-primary-500"></span>
                <span>Chúng tôi áp dụng cơ chế mã hóa cho dữ liệu nhạy cảm trong phạm vi cần thiết khi cung cấp dịch vụ và tuân thủ tiêu chuẩn bảo mật nội bộ.</span>
              </li>
            </ul>
            <div class="mt-5 rounded-lg bg-muted-100 dark:bg-muted-900 p-4 text-muted-600 dark:text-muted-400 nui-paragraph nui-paragraph-xs">
              Lưu ý: Không chia sẻ thông tin đăng nhập và mã token cho bên thứ ba. Hãy bật xác minh 2 bước (nếu có).
            </div>
          </div>

          <!-- Điều khoản -->
          <div class="nui-card nui-card-rounded-md nui-card-default border-none shadow-lg p-5 sm:p-6">
            <h3 class="nui-heading nui-heading-xl nui-weight-medium text-muted-900 dark:text-muted-100 mb-3">
              Điều khoản
            </h3>
            <ul class="space-y-3 text-muted-600 dark:text-muted-400 nui-paragraph nui-paragraph-sm">
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-emerald-500"></span>
                <span>
                  <strong>Thanh toán &amp; hoàn tiền:</strong> Không hoàn tiền với khoản nạp dư/nhầm do người dùng thao tác sai. Vui lòng kiểm tra kỹ trước khi xác nhận.
                </span>
              </li>
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-emerald-500"></span>
                <span>
                  <strong>Tài khoản:</strong> Vui lòng nhập đúng email khi đăng ký. Nếu quên thông tin, liên hệ CSKH để được hỗ trợ xác minh.
                </span>
              </li>
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-emerald-500"></span>
                <span>
                  <strong>Tranh chấp:</strong> Chỉ xử lý khi có bằng chứng xác thực (lịch sử giao dịch, email đăng ký, log hệ thống…).
                </span>
              </li>
              <li class="flex gap-3">
                <span class="mt-1.5 shrink-0 size-2 rounded-full bg-emerald-500"></span>
                <span>
                  <strong>Hoa hồng:</strong> Chính sách minh bạch. Đủ hạn mức có thể yêu cầu rút. Phát hiện gian lận sẽ khóa tài khoản vĩnh viễn và hủy quyền lợi liên quan.
                </span>
              </li>
            </ul>
            <div class="mt-5 rounded-lg bg-muted-100 dark:bg-muted-900 p-4 text-muted-600 dark:text-muted-400 nui-paragraph nui-paragraph-xs">
              Vi phạm Điều khoản có thể dẫn đến tạm khóa hoặc chấm dứt dịch vụ tùy mức độ.
            </div>
          </div>
        </div>

        <!-- Accordion: Câu hỏi thường gặp -->
        <div class="mt-6 nui-card nui-card-rounded-md nui-card-default border-none shadow-lg p-5 sm:p-6">
          <h3 class="nui-heading nui-heading-lg nui-weight-medium text-muted-900 dark:text-muted-100 mb-3">
            Câu hỏi thường gặp
          </h3>
          <div class="divide-y divide-muted-200 dark:divide-muted-800">
            <!-- item -->
            <details class="group py-3">
              <summary class="flex cursor-pointer items-center justify-between">
                <span class="nui-paragraph nui-paragraph-sm text-muted-700 dark:text-muted-300">Tôi có thể cập nhật thông tin tài khoản thế nào?</span>
                <svg class="size-4 text-muted-500 group-open:rotate-180 transition-transform" viewBox="0 0 24 24" fill="none">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
              </summary>
              <div class="mt-2 nui-paragraph nui-paragraph-xs text-muted-600 dark:text-muted-400">
                Truy cập trang hồ sơ &gt; chỉnh sửa thông tin &gt; lưu thay đổi. Một số thay đổi cần xác minh bổ sung.
              </div>
            </details>
            <!-- item -->
            <details class="group py-3">
              <summary class="flex cursor-pointer items-center justify-between">
                <span class="nui-paragraph nui-paragraph-sm text-muted-700 dark:text-muted-300">Khi nào yêu cầu rút hoa hồng được xử lý?</span>
                <svg class="size-4 text-muted-500 group-open:rotate-180 transition-transform" viewBox="0 0 24 24" fill="none">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
              </summary>
              <div class="mt-2 nui-paragraph nui-paragraph-xs text-muted-600 dark:text-muted-400">
                Yêu cầu hợp lệ sẽ được xử lý theo lịch công bố trong trung tâm hỗ trợ. Trường hợp nghi ngờ gian lận có thể bị tạm giữ để xác minh.
              </div>
            </details>
            <!-- item -->
            <details class="group py-3">
              <summary class="flex cursor-pointer items-center justify-between">
                <span class="nui-paragraph nui-paragraph-sm text-muted-700 dark:text-muted-300">Dữ liệu của tôi được bảo vệ ra sao?</span>
                <svg class="size-4 text-muted-500 group-open:rotate-180 transition-transform" viewBox="0 0 24 24" fill="none">
                  <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
              </summary>
              <div class="mt-2 nui-paragraph nui-paragraph-xs text-muted-600 dark:text-muted-400">
                Chúng tôi áp dụng kiểm soát truy cập nội bộ, mã hóa luồng truyền tải và ghi log hoạt động quan trọng để phát hiện bất thường.
              </div>
            </details>
          </div>
        </div>

        <!-- CTA -->
        <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
          <div class="text-muted-600 dark:text-muted-400 nui-paragraph nui-paragraph-sm">
            Bằng việc bấm “Tôi đồng ý”, bạn xác nhận đã đọc và đồng ý với Chính Sách &amp; Điều Khoản.
          </div>
          <div class="flex items-center gap-3">
            <a href="/trang-chu" class="nui-button nui-button-md nui-button-default"> Quay lại </a>
            <a href="#" onclick="swal('OKBILL.ORG','Cảm ơn quý khách !','https://atomu.io/wp-content/uploads/2024/07/FrameThuongHieu-1.png')" class="nui-button nui-button-md nui-button-primary"> Tôi đồng ý </a>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>