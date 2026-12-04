document.addEventListener('DOMContentLoaded', () => {
  const search = document.querySelector('[data-live-search]')
  if (search) {
    search.addEventListener('input', () => {
      const q = search.value.toLowerCase()
      document
        .querySelectorAll('[data-searchable]')
        .forEach(el => (el.hidden = !el.textContent.toLowerCase().includes(q)))
    })
  }
  const files = document.querySelectorAll('input[type=file][data-file-preview]')
  files.forEach(input =>
    input.addEventListener('change', () => {
      const target = document.querySelector(input.dataset.filePreview)
      if (!target) return
      target.innerHTML = ''
      ;[...input.files].forEach(file => {
        const p = document.createElement('div')
        p.className = 'small muted py-1'
        p.textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(
          2
        )} MB`
        target.appendChild(p)
      })
    })
  )
  
  const confirmers = document.querySelectorAll('[data-confirm]')
  confirmers.forEach(el =>
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm)) e.preventDefault()
    })
  )
})
