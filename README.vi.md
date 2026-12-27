# HiTechCloud Dịch vụ HiTechCloud khác (quản lý chung) cho WHMCS

[English](README.md)

Module cấp phát WHMCS `hitechcloud_services`: bán lại dịch vụ **Dịch vụ HiTechCloud khác (quản lý chung)** của HiTechCloud qua User API
công khai của my.hitechcloud.vn. Cần addon lõi
[hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) (giữ thông tin đăng nhập, HTTP client dùng SDK
PHP chính thức, nhập sản phẩm và đồng bộ hằng ngày).

## Ánh xạ hàm

| Hàm WHMCS | Việc xảy ra ở upstream |
|---|---|
| CreateAccount | `POST /order/{product}` (chu kỳ theo dịch vụ, configurable option ánh xạ sang custom field upstream), rồi trả hoá đơn bằng số dư. Chạy lại an toàn: nếu lần trước thanh toán lỗi thì chỉ trả lại đúng hoá đơn đó, không đặt đơn thứ hai |
| SuspendAccount | User API không có tạm ngưng cho loại dịch vụ này: tạm ngưng chỉ ở WHMCS và module ghi rõ điều đó vào ghi chú dịch vụ. |
| UnsuspendAccount | Đảo lại việc tạm ngưng đã làm (bật máy nếu đã tắt) |
| TerminateAccount | `POST /service/{id}/cancel`: gửi yêu cầu huỷ, cuối kỳ upstream hoặc ngay (thiết lập "On terminate"). Báo là đã gửi yêu cầu, không báo là đã xoá xong |
| Renew | `POST /service/{id}/renew`, trả hoá đơn bằng số dư |
| ChangePackage | Chỉ khi dịch vụ có sản phẩm mới trong `GET /service/{id}/upgrade`; nếu không thì báo lỗi rõ ràng |
| TestConnection | `GET /details` bằng token của server |
| Trang khách | Thông tin dịch vụ từ API (không hiển thị bí mật) và các thao tác bên dưới |
| Quản trị | Tab dịch vụ: mã upstream (gõ mã để liên kết dịch vụ upstream có sẵn), trạng thái, ngày hết hạn, đơn / hoá đơn, ghi chú. Nút: "Sync from HiTechCloud" và mọi thao tác bên dưới không cần nhập liệu (thao tác cần nhập liệu nằm ở trang khách) |





## Thao tác dịch vụ

Thao tác chỉ hiện khi `GET /service/{id}/methods` của dịch vụ đó có route tương ứng, nên khách
không thấy nút mà dịch vụ upstream không làm được.

| Khoá | Thao tác | Ai dùng | Route upstream |
|---|---|---|---|
| — | Chưa có API vận hành riêng: trang dịch vụ chỉ hiển thị bản ghi dịch vụ upstream. | | |

## Cài đặt

1. Cài và cấu hình [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) trước.
2. Giải nén `hitechcloud-whmcs-services-<version>.zip` vào thư mục gốc WHMCS (gói chứa `modules/servers/hitechcloud_services`).
3. Tuỳ chọn: System Settings → Servers → thêm server loại **hitechcloud_services**, hostname
   `api.hitechcloud.vn` hoặc `ote.hitechcloud.vn`, mật khẩu là token, nếu muốn dùng token khác
   token lưu trong addon.
4. Addons → HiTechCloud Reseller → Import: chọn sản phẩm của nhóm này (nhận theo từ khoá:
   all categories) và module `hitechcloud_services`. Hoặc tự tạo sản phẩm với module `hitechcloud_services` và chọn sản
   phẩm upstream ở "Upstream product ID".

## Thiết lập sản phẩm

| Thiết lập | Ý nghĩa |
|---|---|
| Upstream product ID | Mã sản phẩm HiTechCloud (import tự điền) |
| Billing cycle | `auto` = theo chu kỳ dịch vụ WHMCS, hoặc cố định một chu kỳ upstream |
| On suspend | `local` hoặc `poweroff` (chỉ khi dịch vụ hỗ trợ) |
| On terminate | `end` = cuối kỳ upstream, `immediate` = ngay |
| Auto-pay upstream | Trả hoá đơn upstream bằng số dư |
| Option map | `tên option WHMCS = mã custom field upstream`, mỗi dòng một cặp |
| Client actions | Cho khách dùng các thao tác ở trang khách |

## Thử trên OTE

Đặt môi trường `ote` trong addon (hoặc hostname server `ote.hitechcloud.vn`). OTE trả lời như
production nhưng mô phỏng thao tác ghi, không cấp phát và không tính tiền.

## Phát triển

Test cần core đặt cạnh module: `git clone https://github.com/hitechcloudvn/hitechcloud-whmcs-core core && composer
install --working-dir=core`, rồi chạy `core/modules/addons/hitechcloud/vendor/bin/phpunit`.

## Giấy phép

MIT, xem [LICENSE](LICENSE).
