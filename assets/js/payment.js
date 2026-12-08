(function () {
  'use strict';

  var payButton = document.getElementById('pay-button');
  if (!payButton || !window.BookingForm || !window.BOOKING_API) return;

  function apiPost(url, payload) {
    return fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    }).then(function (res) {
      return res.json().then(function (data) {
        return { status: res.status, data: data };
      });
    });
  }

  payButton.addEventListener('click', function () {
    if (!window.JAGMOHAN || !window.JAGMOHAN.razorpayEnabled) {
      BookingForm.setStatus('Razorpay is not configured. Add test keys to .env, or contact via WhatsApp to book.', 'error');
      return;
    }
    if (typeof Razorpay === 'undefined') {
      BookingForm.setStatus('Payment library failed to load. Check your connection and try again.', 'error');
      return;
    }

    var payload = BookingForm.getPayload();
    BookingForm.setLoading(true);
    BookingForm.setStatus('Creating secure payment order…', null);

    apiPost(window.BOOKING_API.createOrder, payload)
      .then(function (result) {
        var data = result.data || {};
        if (!data.ok) {
          throw new Error(data.error || 'Could not create payment order.');
        }

        if (data.booking_reference) {
          var refInput = document.getElementById('booking_reference');
          if (refInput) refInput.value = data.booking_reference;
        }

        BookingForm.setStatus('Opening Razorpay Checkout…', null);

        var options = {
          key: data.key_id,
          amount: data.amount_paise,
          currency: data.currency || 'INR',
          name: 'Jagmohan Sapra',
          description: 'Astrology Consultation',
          order_id: data.order_id,
          prefill: data.prefill || {},
          notes: data.notes || {},
          theme: { color: '#39245C' },
          modal: {
            ondismiss: function () {
              BookingForm.setLoading(false);
              BookingForm.setStatus('Payment cancelled. You can try again — your details remain on this form.', 'error');
              // Soft redirect option
              // window.location.href = window.BOOKING_API.failedPage + '?ref=' + encodeURIComponent(data.booking_reference || '') + '&reason=cancelled';
            }
          },
          handler: function (response) {
            BookingForm.setStatus('Verifying payment on the server…', null);
            apiPost(window.BOOKING_API.verifyPayment, {
              csrf_token: payload.csrf_token,
              booking_reference: data.booking_reference,
              razorpay_order_id: response.razorpay_order_id,
              razorpay_payment_id: response.razorpay_payment_id,
              razorpay_signature: response.razorpay_signature
            }).then(function (verifyResult) {
              var v = verifyResult.data || {};
              if (!v.ok) {
                throw new Error(v.error || 'Payment verification failed.');
              }
              BookingForm.setStatus('Payment verified. Redirecting…', 'success');
              window.location.href = v.redirect || (window.BOOKING_API.successPage + '?ref=' + encodeURIComponent(v.booking_reference || ''));
            }).catch(function (err) {
              BookingForm.setLoading(false);
              BookingForm.setStatus(err.message || 'Verification failed. Contact us with your payment ID.', 'error');
            });
          }
        };

        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function () {
          BookingForm.setLoading(false);
          BookingForm.setStatus('Payment failed. Please try again or use WhatsApp for help.', 'error');
        });
        rzp.open();
        BookingForm.setLoading(false);
      })
      .catch(function (err) {
        BookingForm.setLoading(false);
        BookingForm.setStatus(err.message || 'Something went wrong. Please try again.', 'error');
      });
  });
})();
