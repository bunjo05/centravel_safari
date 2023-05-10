import React, { useEffect, useState } from "react";
import axios from "axios";
import { Link } from "react-router-dom";
import { GrStatusGoodSmall } from "react-icons/gr";

const BookingList = () => {
  const [bookings, setBookings] = useState([]);
  const [trips, setTrips] = useState([]);

  useEffect(() => {
    getBookings();
  }, []);

  useEffect(() => {
    getTrips();
  }, []);

  const getBookings = async () => {
    const response = await axios.get("http://localhost:5000/bookings");
    setBookings(response.data);
  };

  const getTrips = async () => {
    const response = await axios.get("http://localhost:5000/trips");
    setTrips(response.data);
  };

  const deleteBooking = async (bookingId) => {
    await axios.delete(`http://localhost:5000/bookings/${bookingId}`);
    getBookings();
  };

  return (
    <div>
      <h1 className="title">Bookings</h1>
      <h2 className="subtitle">List of Bookings</h2>
      {/* <Link to="/trips/add" className="button is-primary mb-2">
        Add New
      </Link> */}
      <table className="table is-striped is-fullwidth">
        <thead className="text-center align-center">
          <tr>
            <th className="text-center align-center">No</th>
            <th className="text-center align-center">Trip Name</th>
            <th className="text-center align-center">Tourist Names</th>
            <th className="text-center align-center">Status</th>
            <th className="text-center align-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          {bookings.map((booking, index) => (
            <tr key={booking.id}>
              <td>{index + 1}</td>
              <td>{booking.TripName}</td>
              <td>{`${booking.fName} ${booking.lName}`}</td>
              <td>
                <i className="text-[#039514] flex justify-center">
                  <GrStatusGoodSmall />
                </i>
              </td>
              <td className="flex gap-2">
                <Link
                  to={`/bookings/view/${booking.id}`}
                  className="button is-small is-info"
                >
                  View
                </Link>
                <button
                  onClick={() => deleteBooking(booking.id)}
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

export default BookingList;
