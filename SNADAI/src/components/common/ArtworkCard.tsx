import { Artwork } from "../../types/artwork";

const ArtworkCard = ({ artwork }: { artwork: Artwork }) => (
  <div className="border rounded shadow p-4">
    <img src={artwork.imageUrl} alt={artwork.title} className="w-full h-48 object-cover rounded mb-2" />
    <h3 className="font-bold">{artwork.title}</h3>
    <p className="text-sm text-gray-600">{artwork.description}</p>
    <p className="text-blue-600 font-semibold mt-2">${artwork.price}</p>
  </div>
);

export default ArtworkCard;
