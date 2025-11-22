class SinglePost {

  comebackBtn() {
    const btn = document.querySelector('#single-post .btn-comeback-articles');

    btn.addEventListener('click', function () {
      window.location.href = window.location.origin + '/wordpress' + '/articulos';
    });
  }
}

const singlePost = new SinglePost();
window.addEventListener('DOMContentLoaded', singlePost.comebackBtn);