import { User } from "../../types/user";

const ArtistCard = ({ artist }: { artist: User }) => (
  <div className="border rounded shadow p-4">
    <h3 className="font-bold">{artist.name}</h3>
    <p className="text-sm text-gray-600">{artist.email}</p>
  </div>
);

export default ArtistCard;
