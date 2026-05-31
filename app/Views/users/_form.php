<?php /**
 * Reusable user form partial. Includes client-side preview and basic inline validation.
 */ ?>

<?= csrf_field() ?>

<form id="user-form" action="<?= base_url('users/store') ?>" method="post" enctype="multipart/form-data" class="grid grid-cols-1 gap-4">

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
        <input id="name" name="name" value="<?= old('name') ?>" required placeholder="e.g. Juan dela Cruz" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2" />
        <p id="err-name" class="mt-1 text-xs text-rose-600 hidden">Please enter a full name.</p>
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
        <input id="email" name="email" value="<?= old('email') ?>" required type="email" placeholder="e.g. juan@example.com" class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2" />
        <p id="err-email" class="mt-1 text-xs text-rose-600 hidden">Please enter a valid email address.</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Profile Photo</label>
        <div id="drop-zone-form" class="mt-1 relative rounded-lg border-2 border-dashed border-slate-200 bg-white/60 p-4 hover:border-indigo-300 focus-within:border-indigo-300">
            <input type="file" name="avatar" id="avatar-file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
            <div class="flex flex-col items-center justify-center gap-2 py-6">
                <svg class="h-8 w-8 text-indigo-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0l4 4m-4-4L3 8m13 8v-6m0 0l4 4m-4-4l-4 4"/></svg>
                <p class="text-sm text-slate-600">Click to browse or drag & drop your photo</p>
                <p class="text-xs text-slate-400">PNG, JPG, JPEG, GIF · Max 2 MB</p>
            </div>
            <div id="preview-wrap-form" class="hidden absolute right-4 top-4">
                <div class="relative">
                    <img id="preview-img-form" src="" alt="Preview" class="w-20 h-20 rounded-full object-cover border-2 border-white shadow-sm" />
                    <button type="button" id="remove-preview-form" class="absolute -top-2 -right-2 bg-white rounded-full p-1 shadow focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500">✕</button>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <a href="<?= base_url('users') ?>" class="text-sm text-slate-600 px-3 py-2 rounded-md hover:bg-slate-50">Cancel</a>
        <button type="submit" id="submit-user" class="ml-auto inline-flex items-center gap-2 bg-brand text-white px-4 py-2 rounded-lg font-medium hover:bg-brand-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Create User</button>
    </div>
</form>

<script>
    (function(){
        const input = document.getElementById('avatar-file');
        const dropZone = document.getElementById('drop-zone-form');
        const previewWrap = document.getElementById('preview-wrap-form');
        const previewImg = document.getElementById('preview-img-form');
        const removeBtn = document.getElementById('remove-preview-form');
        const form = document.getElementById('user-form');
        const nameField = document.getElementById('name');
        const emailField = document.getElementById('email');
        const errName = document.getElementById('err-name');
        const errEmail = document.getElementById('err-email');

        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            previewImg.src = URL.createObjectURL(file);
            previewWrap.classList.remove('hidden');
        });

        dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('border-indigo-300'); });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-indigo-300'));
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('border-indigo-300');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files;
                previewImg.src = URL.createObjectURL(file);
                previewWrap.classList.remove('hidden');
            }
        });

        removeBtn.addEventListener('click', () => {
            input.value = '';
            previewImg.src = '';
            previewWrap.classList.add('hidden');
        });

        // Basic client-side validation
        form.addEventListener('submit', function (e) {
            let valid = true;
            errName.classList.add('hidden'); errEmail.classList.add('hidden');
            if (!nameField.value.trim()) { errName.classList.remove('hidden'); valid = false; }
            const emailVal = emailField.value.trim();
            if (!emailVal || !/^\S+@\S+\.\S+$/.test(emailVal)) { errEmail.classList.remove('hidden'); valid = false; }
            if (!valid) { e.preventDefault(); nameField.focus(); }
        });
    })();
</script>
