@extends('layouts.profile')

@section('title', 'Hồ sơ của tôi')

@section('content')
    <h1 class="text-3xl font-extrabold uppercase mb-8">Chỉnh Sửa Hồ Sơ</h1>

    <section class="mb-8 rounded-xl border border-[#DCDAD2] bg-white p-5">
        <h2 class="text-lg font-bold">Giới thiệu bạn bè</h2>
        <p class="mt-1 text-sm text-gray-600">Gửi mã này cho bạn. Khi bạn của bạn nhập mã lúc đăng ký, mỗi người nhận một mã miễn phí vận chuyển.</p>
        <div class="mt-3 flex flex-wrap items-center gap-3">
            <code class="rounded bg-[#F0EFE9] px-4 py-2 text-lg font-bold tracking-wider">{{ auth()->user()->referral_code ?? 'Mã sẽ được tạo sau khi cập nhật hệ thống' }}</code>
        </div>
        <h3 class="mt-5 font-bold">Mã miễn phí vận chuyển của bạn</h3>
        @forelse($shippingRewards as $reward)
            <p class="mt-2 text-sm">Mã <code class="font-bold">{{ $reward->code }}</code> · dùng một lần, hết hạn {{ $reward->ends_at?->format('d/m/Y') ?? 'không thời hạn' }}. Nhập mã tại bước thanh toán.</p>
        @empty
            <p class="mt-2 text-sm text-gray-600">Chưa có mã. Hãy đánh giá sản phẩm đã nhận hoặc đăng ký bằng mã giới thiệu của bạn bè.</p>
        @endforelse
    </section>

    <form id="profileForm" action="{{ route('profile.update') }}" method="POST" onsubmit="return handleProfileSubmit(event)" novalidate >
        @csrf
        @method('PUT') 
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Họ Tên</label>
                <input type="text" id="prof-name" name="name" value="{{ old('name', $profileData['name']) }}" required class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
                <p id="err-name" class="text-red-500 text-xs mt-1 font-semibold">@error('name') {{ $message }} @enderror</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Giới tính</label>
                <select name="gender" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500 cursor-pointer">
                    <option value="" {{ old('gender', $profileData['gender']) == '' ? 'selected' : '' }}>Chọn giới tính</option>
                    <option value="nam" {{ old('gender', $profileData['gender']) == 'nam' ? 'selected' : '' }}>Nam</option>
                    <option value="nữ" {{ old('gender', $profileData['gender']) == 'nữ' ? 'selected' : '' }}>Nữ</option>
                    <option value="khác" {{ old('gender', $profileData['gender']) == 'khác' ? 'selected' : '' }}>Khác</option>
                </select>
                @error('gender') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Ngày sinh</label>
                <input type="date" name="birth_date" value="{{ old('birth_date', $profileData['birth_date']) }}" onkeydown="return false" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500 cursor-pointer">
                @error('birth_date') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Tuổi</label>
                <input type="number" id="prof-age" name="age" value="{{ old('age', $profileData['age']) }}" min="1" max="200" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
                <p id="err-age" class="text-red-500 text-xs mt-1 font-semibold">@error('age') {{ $message }} @enderror</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Email</label>
                <input type="email" value="{{ $profileData['email'] }}" readonly class="w-full bg-[#e8e6df] text-gray-500 border border-[#DCDAD2] rounded-lg p-3 cursor-not-allowed">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">SĐT</label>
                <input type="text" id="prof-phone" name="phone_number" value="{{ old('phone_number', $profileData['phone_number']) }}" placeholder="0xxxxxxxxx" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
                <p id="err-phone" class="text-red-500 text-xs mt-1 font-semibold">@error('phone_number') {{ $message }} @enderror</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Địa chỉ</label>
                <input type="text" name="address" value="{{ old('address', $profileData['address']) }}" placeholder="Số nhà, Tên đường, Phường/Xã, Quận/Huyện, Tỉnh/Thành phố" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
                @error('address') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" id="btn-submit" class="bg-[#181818] text-white font-bold uppercase rounded-lg px-8 py-3 hover:bg-black transition-colors flex items-center justify-center cursor-pointer">
                <span id="btn-text">Lưu Thay Đổi</span>
                <svg id="btn-spinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </button>
            
            <button type="reset" onclick="clearProfileErrors()" class="bg-[#DCDAD2] text-gray-700 font-bold uppercase rounded-lg px-8 py-3 hover:bg-gray-300 transition-colors cursor-pointer">
                Hủy
            </button>
        </div>
    </form>

    <script>
        function handleProfileSubmit(e) {
            // Reset lỗi cũ trên giao diện
            document.querySelectorAll('p[id^="err-"]').forEach(el => el.innerText = '');

            
            
            let isValid = true;
            const name = document.getElementById('prof-name').value.trim();
            const phone = document.getElementById('prof-phone').value.trim();
            const age = document.getElementById('prof-age').value.trim();

            if (!name) {
                document.getElementById('err-name').innerText = 'Họ tên không được để trống.';
                isValid = false;
            }

            if (phone && !/^(0)[0-9]{9}$/.test(phone)) {
                document.getElementById('err-phone').innerText = 'Số điện thoại phải có đúng 10 chữ số và bắt đầu bằng số 0.';
                isValid = false;
            }

            if (age && parseInt(age) > 200) {
                document.getElementById('err-age').innerText = 'Tuổi không hợp lệ (phải nhỏ hơn 201).';
                isValid = false;
            }


            if (!isValid) {
                e.preventDefault();
                return false;
            }

            // hiệu ứng Loading Spinner
            document.getElementById('btn-text').classList.add('hidden');
            document.getElementById('btn-spinner').classList.remove('hidden');
            document.getElementById('btn-submit').classList.add('opacity-70', 'cursor-not-allowed');
            return true;
        }

        function clearProfileErrors() {
            document.querySelectorAll('p[id^="err-"]').forEach(el => el.innerText = '');
        }
    </script>
@endsection
