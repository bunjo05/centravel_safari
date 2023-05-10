import React, { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import axios from "axios";

const TripList = () => {
  const [trips, setTrips] = useState([]);

  useEffect(() => {
    getTrips();
  }, []);

  const getTrips = async () => {
    const response = await axios.get("http://localhost:5000/trips");
    setTrips(response.data);
  };

  const deleteTrip = async (tripId) => {
    await axios.delete(`http://localhost:5000/trips/${tripId}`);
    getTrips();
  };

  return (
    <div>
      <h1 className="title">Trips</h1>
      <h2 className="subtitle">List of Trips</h2>
      <Link to="/trips/add" className="button is-primary mb-2">
        Add New
      </Link>
      <table className="table is-striped is-fullwidth">
        <thead>
          <tr>
            <th>No</th>
            <th>Trip Image</th>
            <th>Trip Name</th>
            <th>Short Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {trips.map((trip, index) => (
            <tr key={trip.uuid}>
              <td>{index + 1}</td>
              <td>
                <img className="w-[70px] rounded-md" src={trip.url} alt="" />
              </td>
              {/* <td>{trip.url}</td> */}
              <td>{trip.TripName}</td>
              <td>{trip.ShortDescription}</td>
              {/* <td>{trip.user.name}</td> */}
              <td className="flex gap-2">
                <Link
                  to={`/trips/edit/${trip.uuid}`}
                  className="button is-small is-info"
                >
                  Edit
                </Link>
                <button
                  onClick={() => deleteTrip(trip.uuid)}
                  className="button is-small is-danger"
                >
                  Delete
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
};

export default TripList;
