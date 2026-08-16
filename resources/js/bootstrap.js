import axios from 'axios';

window.axios = axios;

axios.defaults.baseURL = '/api/v1';
axios.defaults.withCredentials = true;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';

const csrfToken = document.head.querySelector('meta[name="csrf-token"]');

if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
}

axios.interceptors.response.use(
    (response) => response,
    (error) => {
        if (
            error.response?.status === 403
            && error.response?.data?.code === 'account_suspended'
            && !window.location.pathname.startsWith('/account-suspended')
        ) {
            window.location.assign('/account-suspended');
        }

        return Promise.reject(error);
    },
);
