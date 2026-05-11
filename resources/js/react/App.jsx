import { useState } from "react";
import Login from "./login";
import Pets from "./pets";
import Favorites from "./Favorites";
import AdminDashboard from "./AdminDashboard";
import { clearAuth, getUser } from "./api";

export default function App() {
    const [user, setUser] = useState(getUser());
    const [page, setPage] = useState("pets");

    function logout() {
        clearAuth();
        setUser(null);
        setPage("pets");
    }

    if (!user) {
        return (
            <div className="react-page">
                <Login onLogin={setUser} />
            </div>
        );
    }

    return (
        <div className="react-page">
            <nav className="react-nav">
                <h1>🐾 PetFam React</h1>

                <div>
                    <button onClick={() => setPage("pets")}>Pets</button>

                    {(user.role === "user" || user.role === "admin") && (
                        <button onClick={() => setPage("favorites")}>
                            Favorites
                        </button>
                    )}

                    {user.role === "admin" && (
                        <button onClick={() => setPage("admin")}>
                            Admin Dashboard
                        </button>
                    )}

                    <button onClick={logout}>Logout</button>
                </div>
            </nav>

            <div className="user-box">
                Logged in as <strong>{user.name}</strong> — Role:{" "}
                <strong>{user.role}</strong>
            </div>

            {page === "pets" && <Pets />}
            {page === "favorites" && <Favorites />}
            {page === "admin" && <AdminDashboard />}
        </div>
    );
}