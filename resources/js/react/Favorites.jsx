import { useEffect, useState } from "react";
import { apiRequest } from "./api";

export default function Favorites() {
    const [favorites, setFavorites] = useState([]);
    const [error, setError] = useState("");

    async function loadFavorites() {
        try {
            const data = await apiRequest("/favorites");
            setFavorites(data.data || data);
        } catch (err) {
            setError(err.message);
        }
    }

    async function removeFavorite(petId) {
        try {
            await apiRequest(`/pets/${petId}/favorite`, {
                method: "POST",
            });

            loadFavorites();
        } catch (err) {
            alert(err.message);
        }
    }

    useEffect(() => {
        loadFavorites();
    }, []);

    return (
        <section>
            <h2>My Favorites</h2>

            {error && <div className="error">{error}</div>}

            {favorites.length === 0 ? (
                <p>No favorite pets yet.</p>
            ) : (
                <div className="grid">
                    {favorites.map((pet) => (
                        <div className="pet-card" key={pet.id}>
                            {pet.image_url && (
                                <img src={pet.image_url} alt={pet.name} />
                            )}

                            <h3>{pet.name}</h3>

                            <p>
                                <strong>Type:</strong>{" "}
                                {pet.type || pet.species || "N/A"}
                            </p>

                            <p>{pet.description || "No description available."}</p>

                            <button onClick={() => removeFavorite(pet.id)}>
                                Remove Favorite
                            </button>
                        </div>
                    ))}
                </div>
            )}
        </section>
    );
}