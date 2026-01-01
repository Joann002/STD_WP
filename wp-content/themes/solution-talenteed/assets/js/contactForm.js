const contact = document.querySelector('#contact-form');

if (contact) {
  contact.addEventListener('submit', (e) => {
    e.preventDefault();

    contact.querySelector('.send-text').classList.add('d-none');
    contact.querySelector('.loader').classList.remove('d-none');

    const name = contact.querySelector('#name').value;
    const email = contact.querySelector('#email').value;
    const subject = contact.querySelector('#subject').value;
    const message = contact.querySelector('#message').value;

    fetch('https://api.rhosa.net/api/mailer', {
      method: 'post',
      headers: {
        'Content-type': 'application/json',
      },
      body: JSON.stringify({
        query: `
          {
            sendFromContactForm(name: "${name}", email: "${email}", message: "${message}", subject: "${subject}")
          }
        `,
      }),
    })
      .then(() => {
        document.querySelector('#alert-success').style.display = 'block';

        contact.querySelector('#name').value = '';
        contact.querySelector('#email').value = '';
        contact.querySelector('#subject').value = '';
        contact.querySelector('#message').value = '';
      })
      .catch(() => {
        document.querySelector('#alert-error').style.display = 'block';
      })
      .finally(() => {
        contact.querySelector('.loader').classList.add('d-none');
        contact.querySelector('.send-text').classList.remove('d-none');
      });
  });

  const closes = document.querySelectorAll('.closeAlert');

  closes.forEach((element) => {
    element.addEventListener('click', () => {
      document.querySelector('#alert-success').style.display = 'none';
      document.querySelector('#alert-error').style.display = 'none';
    });
  });
}
