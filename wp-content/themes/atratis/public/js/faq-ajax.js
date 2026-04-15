document.addEventListener('DOMContentLoaded', function () {
    const faqSections = document.querySelectorAll('.secao-faq');

    if (!faqSections.length || typeof atratisFaqAjax === 'undefined') {
        return;
    }

    function bindFaqAccordion(scope) {
        const faqItems = scope.querySelectorAll('.faq__item');

        faqItems.forEach(function (item) {
            const question = item.querySelector('.faq__question');
            const answer = item.querySelector('.resposta');

            if (!question || !answer) {
                return;
            }

            question.addEventListener('click', function () {
                const isActive = item.classList.contains('active');

                faqItems.forEach(function (otherItem) {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');

                        const otherAnswer = otherItem.querySelector('.resposta');
                        if (otherAnswer) {
                            otherAnswer.style.maxHeight = null;
                        }
                    }
                });

                if (isActive) {
                    item.classList.remove('active');
                    answer.style.maxHeight = null;
                } else {
                    item.classList.add('active');
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                }
            });
        });
    }

    faqSections.forEach(function (faqSection) {
        const faqFilter = faqSection.querySelector('#faq-filter');
        const faqWrapper = faqSection.querySelector('#faq-wrapper');

        if (!faqFilter || !faqWrapper) {
            return;
        }

        faqFilter.addEventListener('at-select-change', function (event) {
            const category = event && event.detail && event.detail.value ? event.detail.value : 'all';
            const formData = new URLSearchParams();

            formData.append('action', 'atratis_filter_faq');
            formData.append('nonce', atratisFaqAjax.nonce);
            formData.append('category', category);
            formData.append('page_url', atratisFaqAjax.current_page_url || window.location.href);

            faqWrapper.style.opacity = '0.5';
            faqWrapper.style.pointerEvents = 'none';

            fetch(atratisFaqAjax.ajax_url, {
                method: 'POST',
                body: formData,
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                }
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    if (!data.success || !data.data || typeof data.data.html !== 'string') {
                        throw new Error('Resposta AJAX inválida.');
                    }

                    faqWrapper.innerHTML = data.data.html;
                    bindFaqAccordion(faqWrapper);
                })
                .catch(function (error) {
                    console.error('Erro ao filtrar FAQ:', error);
                })
                .finally(function () {
                    faqWrapper.style.opacity = '1';
                    faqWrapper.style.pointerEvents = 'auto';
                });
        });
    });
});
