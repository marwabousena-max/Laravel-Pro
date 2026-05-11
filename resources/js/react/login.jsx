import { useState } from "react";
import { apiRequest, saveAuth } from "./api";

export default function Login({ onLogin }) {
    const [form, setForm] = useState({
        email: "",
        password: "",
    });

    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    function handleChange(e) {
        setForm({
            ...form,
            [e.target.name]: e.target.value,
        });
    }

    async function handleSubmit(e) {
        e.preventDefault();
        setError("");
        setLoading(true);

        try {
            const data = await apiRequest("/login", {
                method: "POST",
                body: JSON.stringify({
                    email: form.email,
                    password: form.password,
                    device_name: "react-frontend",
                }),
            });

            saveAuth(data.token, data.user);
            onLogin(data.user);
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    }

    return (
        <div className="auth-card">
            <h1>Login</h1>
            <p>Login to access the React API frontend.</p>

            {error && <div className="error">{error}</div>}

            <form onSubmit={handleSubmit}>
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value={form.email}
                    onChange={handleChange}
                    required
                />

                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    value={form.password}
                    onChange={handleChange}
                    required
                />

                <button type="submit" disabled={loading}>
                    {loading ? "Please wait..." : "Login"}
                </button>
            </form>

            <p>
                Need an account?{" "}
                <a href="/register">
                    Register from Laravel page
                </a>
            </p>
        </div>
    );
}