import { useEffect, useState } from "react";
import { apiRequest } from "./api";

export default function AdminDashboard() {
    const [stats, setStats] = useState(null);
    const [error, setError] = useState("");

    async function loadStats() {
        try {
            const data = await apiRequest("/admin/dashboard");
            setStats(data);
        } catch (err) {
            setError(err.message);
        }
    }

    useEffect(() => {
        loadStats();
    }, []);

    if (error) {
        return (
            <div>
                <h2>Admin Dashboard Statistics</h2>
                <div className="error">{error}</div>
                <p>
                    Make sure the API route
                    <strong> /api/v1/admin/dashboard </strong>
                    exists.
                </p>
            </div>
        );
    }

    if (!stats) {
        return <p>Loading statistics...</p>;
    }

    return (
        <section>
            <h2>Admin Dashboard Statistics</h2>

            <div className="stats-grid">
                {Object.entries(stats).map(([key, value]) => (
                    <div className="stat-card" key={key}>
                        <h3>{value}</h3>
                        <p>{key.replaceAll("_", " ")}</p>
                    </div>
                ))}
            </div>
        </section>
    );
}