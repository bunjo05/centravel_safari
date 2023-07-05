import React, { useEffect, useState } from "react";
import axios from "axios";
import { useParams } from "react-router-dom";
import { Link } from "react-router-dom";

const ViewBooking = () => {
  const { id } = useParams();
  const [booking, setBooking] = useState([]);

  const getBookingById = async () => {
    const booking = await axios.get(`http://localhost:5000/bookings/${id}`);
    setBooking(booking.data);
  };
  useEffect(() => {
    getBookingById();
  }, [id]);

  return (
    <div>
      <h2 className="text-[30px] font-bold text-center my-[20px]">BOOKING</h2>

      <div className="flex justify-evenly gap-10">
        <table className="table is-striped is-fullwidth">
          <tbody>
            <tr>
              <td>Tourist Name</td>
              <td className="font-bold">{`${booking.fName} ${booking.lName}`}</td>
            </tr>
            <tr>
              <td>Tourist Attraction</td>
              <td className="font-bold">{booking.TripName}</td>
            </tr>
            <tr>
              <td>Trip Image</td>
              <td>
                <img
                  className="w-[150px] rounded-md"
                  src={booking.TripImage}
                  alt=""
                />
              </td>
            </tr>

            <tr>
              <td>Tourist Country</td>
              <td className="font-bold">{booking.country}</td>
            </tr>
            <tr>
              <td>Tourist Email</td>
              <td className="font-bold">{booking.email}</td>
            </tr>
            <tr>
              <td>Tourist Phone Number</td>
              <td className="font-bold">{booking.pNumber}</td>
            </tr>
            <tr>
              <td>Additional Message</td>
              <td className="font-bold">{booking.message}</td>
            </tr>
            <tr>
              <td>Preferred Travel Dates</td>
              <td className="font-bold">{booking.sdate}</td>
            </tr>
            <tr>
              <td>Trip Includes</td>
              <td className="font-bold">{booking.TripIncludes}</td>
            </tr>
            <tr>
              <td>Trip Excludes</td>
              <td className="font-bold">{booking.TripExcludes}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <Link
        to={`/bookings/edit/${booking.id}`}
        className="button is-small is-info"
      >
        Edit
      </Link>
    </div>
  );
};

export default ViewBooking;
