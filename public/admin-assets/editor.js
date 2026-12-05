// Rich-text editor for blog posts (TinyMCE, self-hosted, GPL).
// The server cleans the HTML again on save.
(function () {
  var field = document.querySelector('textarea[data-rte]');
  if (!field || !window.tinymce) return;
  var token = document.querySelector('input[name="_token"]').value;
  var dark = document.documentElement.dataset.theme === 'dark';

  function upload(blobInfo, progress) {
    var data = new FormData();
    data.append('image', blobInfo.blob(), blobInfo.filename());
    data.append('_token', token);
    return fetch(field.dataset.upload, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
      .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.message || 'Image upload failed.'); return j.url; }); });
  }

  tinymce.init({
    target: field,
    license_key: 'gpl',
    base_url: field.dataset.base,
    suffix: '.min',
    skin: dark ? 'oxide-dark' : 'oxide',
    content_css: dark ? 'dark' : 'default',
    plugins: 'lists advlist link image autolink code wordcount fullscreen autoresize',
    menubar: false,
    toolbar: 'undo redo | blocks | bold italic underline strikethrough | bullist numlist blockquote | link image gallery | removeformat | code fullscreen',
    toolbar_sticky: true,
    toolbar_sticky_offset: 58,
    block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
    min_height: 450,
    autoresize_bottom_margin: 30,
    branding: false,
    promotion: false,
    statusbar: true,
    elementpath: false,
    // only what the site can show (matches the server-side cleaner)
    valid_elements: 'p,br,h2,h3,h4,strong/b,em/i,u,s,a[href|target|rel],ul,ol,li,blockquote,img[src|alt],pre,code',
    invalid_styles: '*',
    link_default_target: '_blank',
    link_assume_external_targets: 'https',
    image_dimensions: false,
    image_description: true,
    relative_urls: false,
    remove_script_host: true,
    automatic_uploads: true,
    paste_data_images: true,
    images_file_types: 'png,jpg,jpeg,webp,gif',
    images_upload_handler: upload,
    content_style: 'body{font-family:Inter,system-ui,sans-serif;font-size:15px;line-height:1.7;padding:6px 10px}' +
      'img{max-width:100%;height:auto;border-radius:8px}blockquote{border-left:4px solid #2563eb;margin-left:0;padding-left:14px;color:#64748b}',
    setup: function (editor) {
      editor.ui.registry.addButton('gallery', {
        icon: 'gallery',
        tooltip: 'Gallery images (the two gallery photos show here)',
        onAction: function () { editor.insertContent('<p>[gallery]</p>'); }
      });
    }
  });
})();
