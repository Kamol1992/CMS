console.log('menu_osobnyJS');
document.addEventListener('change', function (e) {
    if (!e.target.classList.contains('menuType')) return;

    let wrapper = e.target.closest('form'); // działa w każdym formularzu
    let type = e.target.value;

    wrapper.querySelector('.pageSelect').classList.add('d-none');
    wrapper.querySelector('.postSelect').classList.add('d-none');
    wrapper.querySelector('.customUrl').classList.add('d-none');

    if (type === '1') wrapper.querySelector('.pageSelect').classList.remove('d-none');
    if (type === '2') wrapper.querySelector('.postSelect').classList.remove('d-none');
    if (type === '3') {
        wrapper.querySelector('.customUrl').classList.remove('d-none');
        wrapper.querySelector('.customUrlInput').setAttribute('required', 'required');
    } else {
        wrapper.querySelector('.customUrlInput').removeAttribute('required');
    }
});
