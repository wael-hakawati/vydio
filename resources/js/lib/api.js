import axios from 'axios';

const csrfMeta = document.querySelector('meta[name="csrf-token"]');

export const api = axios.create({
    baseURL: '/api',
    withCredentials: true,
    headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...(csrfMeta ? { 'X-CSRF-TOKEN': csrfMeta.getAttribute('content') } : {}),
    },
});

export function extractApiError(error, fallback = 'An unexpected error occurred.') {
    if (error?.response?.data?.message) {
        return error.response.data.message;
    }
    if (error?.response?.data?.errors) {
        const firstKey = Object.keys(error.response.data.errors)[0];
        if (firstKey && Array.isArray(error.response.data.errors[firstKey])) {
            return error.response.data.errors[firstKey][0];
        }
    }
    return fallback;
}
