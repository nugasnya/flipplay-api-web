const BASE_URL = "http://localhost:8000/api";

function getToken() {
    return localStorage.getItem("access_token");
}

function getUser() {
    const user = localStorage.getItem("user");
    return user ? JSON.parse(user) : null;
}

function saveAuth(token, user) {
    localStorage.setItem("access_token", token);
    localStorage.setItem("user", JSON.stringify(user));
}

function clearAuth() {
    localStorage.removeItem("access_token");
    localStorage.removeItem("user");
}
