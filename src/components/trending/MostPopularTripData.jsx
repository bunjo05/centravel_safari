import Elephant from "../../assets/Elephant-2.jpg";
import { Link } from "react-router-dom";

const MostPopularTripData = [
  {
    id: 1,
    image: Elephant,
    location: <Link to="/details/1">Queen Elizabeth</Link>,
    activities: "Game Park",
  },
  {
    id: 2,
    image: Elephant,
    location: <Link to="/details/2">Murchison Falls</Link>,
    activities: "Game Park",
  },
  {
    id: 3,
    image: Elephant,
    location: <Link to="/details/3">Kidepo Valley</Link>,
    activities: "Game Park",
  },
  {
    id: 4,
    image: Elephant,
    location: "Jinja Town",
    activities: "Source of the Nile",
  },
  {
    id: 5,
    image: Elephant,
    location: <Link to="/details/8">Bwindi Forest </Link>,
    activities: "Wildlife Reserve",
  },
  {
    id: 6,
    image: Elephant,
    location: <Link to="/details/10">Mgahinga Gorilla</Link>,
    activities: "Wildlife Reserve",
  },
  {
    id: 7,
    image: Elephant,
    location: <Link to="/details/5">Mt. Rwenzori</Link>,
    activities: "Game Park",
  },
  {
    id: 8,
    image: Elephant,
    location: <Link to="/details/6">Mt Elgon National Park</Link>,
    activities: "Game Park",
  },
];
export default MostPopularTripData;
