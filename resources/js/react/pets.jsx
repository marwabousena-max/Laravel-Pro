import { useEffect, useState } from "react";
import { apiRequest, getUser } from "./api";

export default function Pets() {
    const [pets, setPets] = useState([]);
    const [error, setError] = useState("");
    const user = getUser();

    async function loadPets() {
        try {
            const data = await apiRequest("/pets");
            setPets(data.data || data);
        } catch (err) {
            setError(err.message);
        }
    }

    async function addFavorite(petId) {
        try {
            await apiRequest(`/pets/${petId}/favorite`, {
                method: "POST",
            });

            alert("Favorite updated successfully.");
            loadPets();
        } catch (err) {
            alert(err.message);
        }
    }

    useEffect(() => {
        loadPets();
    }, []);

    return (
        <section>
            <h2>Pets</h2>

            {error && <div className="error">{error}</div>}

            <div className="grid">
                {pets.map((pet) => (
                    <div className="pet-card" key={pet.id}>
                        {pet.image_url && (
                            <img src={pet.image_url} alt={pet.name} />
                        )}

                        <h3>{pet.name}</h3>

                        <p>
                            <strong>Status:</strong>{" "}
                            {pet.status || "available"}
                        </p>

                        <p>
                            <strong>Type:</strong>{" "}
                            {pet.type || pet.species || "N/A"}
                        </p>

                        <p>
                            <strong>Breed:</strong>{" "}
                            {pet.breed || "N/A"}
                        </p>

                        <p>
                            <strong>Age:</strong>{" "}
                            {pet.age_label || pet.age || "N/A"}
                        </p>

                        {pet.shelter && (
                            <p>
                                <strong>Shelter:</strong>{" "}
                                {pet.shelter.shelter_name || pet.shelter.name}
                            </p>
                        )}

                        <p>{pet.description || "No description available."}</p>

                        <p>
                            <strong>Favorites:</strong>{" "}
                            {pet.favorites_count ?? 0}
                        </p>

                        {(user?.role === "user" || user?.role === "admin") && (
                            <button onClick={() => addFavorite(pet.id)}>
                                {pet.is_favorite ? "Remove Favorite" : "Favorite"}
                            </button>
                        )}

                        <a href={`/pets/${pet.id}`}>
                            Open Blade Details Page
                        </a>
                    </div>
                ))}
            </div>
        </section>
    );
}