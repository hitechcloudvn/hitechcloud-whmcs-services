<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Dịch vụ khác cho WHMCS: Dịch vụ khác của HiTechCloud thành sản phẩm WHMCS: đặt đơn, gia hạn, khách tự quản lý"></p>

# HiTechCloud Dịch vụ khác cho WHMCS

[English](README.md) · **Tiếng Việt**

Module cấp phát WHMCS `hitechcloud_services` dành cho đại lý HiTechCloud. Module bán mọi sản phẩm HiTechCloud đặt được mà chưa có module riêng, và gọi User API công khai của [my.hitechcloud.vn](https://my.hitechcloud.vn) để đặt, gia hạn, tạm ngưng và huỷ từng dịch vụ. Cần addon lõi [hitechcloud-whmcs-core](https://github.com/hitechcloudvn/hitechcloud-whmcs-core) để giữ thông tin đăng nhập, nhập sản phẩm và đồng bộ hằng ngày.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-whmcs-services-vi.pptx), [PDF](docs/presentation/hitechcloud-whmcs-services-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Module WHMCS làm được gì: Đặt đơn khi khách trả tiền; Mọi sản phẩm đặt được; Bản ghi dịch vụ; Gia hạn và nâng cấp; Tạm ngưng rõ ràng; Tab quản trị"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Khách trả tiền → Module đặt đơn → Trả hoá đơn → Dịch vụ đã mở"></p>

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
| Không có | Chưa có API vận hành riêng: trang dịch vụ chỉ hiển thị bản ghi dịch vụ upstream. | | |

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

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
