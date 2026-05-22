
<script>
 const fileInput = document.getElementById('image');
    const wrap      = document.getElementById('imagePreviewWrap');
    const img       = document.getElementById('imagePreview');
    const form      = document.getElementById('complaintForm');

    const MAX = 2 * 1024 * 1024;
    const allowed = new Set(['image/jpeg','image/png','image/gif','image/webp']);

    function clearPreview() {
      if (img) img.removeAttribute('src');
      if (wrap) wrap.classList.add('d-none');
    }

    if (fileInput && wrap && img) {
      fileInput.addEventListener('change', function () {
        const f = this.files && this.files[0];
        if (!f) { clearPreview(); return; }

        if (!allowed.has(f.type)) {
          toastr.error('نوع الملف غير مسموح. اختر JPEG/PNG/GIF/WEBP.', 'تكافل');
          this.value = '';
          clearPreview();
          return;
        }
        if (f.size > MAX) {
          toastr.error('حجم الصورة يتجاوز 2MB. اختر صورة أصغر.', 'تكافل');
          this.value = '';
          clearPreview();
          return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
          img.src = e.target.result;
          wrap.classList.remove('d-none');
        };
        reader.onerror = () => {
          toastr.error('تعذّر قراءة الصورة.', 'تكافل');
          this.value = '';
          clearPreview();
        };
        reader.readAsDataURL(f);
      });
    }

    if (form) {
      form.addEventListener('reset', () => {
        if (fileInput) fileInput.value = '';
        clearPreview();
      });
    }

</script>
<style>
.preview-img {
  width: 250px;
  height: 250px;
  object-fit: cover;
  border-radius: 6px;
  border: 7px solid #ddd;
}

/* عشان تصير بالنص */
#imagePreviewWrap {
  display: flex;
  justify-content: center; /* أفقي */
  align-items: center;    /* عمودي لو في ارتفاع محدد */
  margin-top: 15px;
}

</style>
