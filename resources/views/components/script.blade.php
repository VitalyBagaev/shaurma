<script src="{{ asset('storage/assets/js/bootstrap.bundle.min.js') }}"></script>
<script>
    document.querySelectorAll('.btn-check').forEach(el => {
        el.addEventListener('click', () => {
          document.querySelector('#formSort').submit()
        })
      })
</script>
