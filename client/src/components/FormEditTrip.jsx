import React, { useEffect } from "react";
import { useState } from "react";
import axios from "axios";
import { useNavigate, useParams } from "react-router-dom";

const FormEditTrip = () => {
  const [msg, setMsg] = useState("");
  const [file, setFile] = useState("");
  const [preview, setPreview] = useState("");
  const navigate = useNavigate();

  //   const [TripImage, setTripImage] = useState("");
  const [TripName, setTripName] = useState("");
  const [TripLocation, setTripLocation] = useState("");
  const [Site, setSite] = useState("");
  const [Rating, setRating] = useState("");
  const [Days, setDays] = useState("");
  const [Suitable, setSuitable] = useState("");
  const [Species, setSpecies] = useState("");
  const [TripAdvise, setTripAdvise] = useState("");
  const [TripIncludes, setTripIncludes] = useState("");
  const [TripExcludes, setTripExcludes] = useState("");
  const [TripItinerary, setTripItinerary] = useState("");
  const [Description, setDescription] = useState("");
  const [DetailedDescription, setDetailedDescription] = useState("");
  const [TripOverview, setTripOverview] = useState("");
  const [MinAge, setMinAge] = useState("");
  const [MinPrice, setMinPrice] = useState("");
  const [SoloPrice, setSoloPrice] = useState("");
  const [CouplePrice, setCouplePrice] = useState("");
  const [ShortDescription, setShortDescription] = useState("");
  const { id } = useParams();

  useEffect(() => {
    const getTripById = async () => {
      try {
        const response = await axios.get(`http://localhost:5000/trips/${id}`);
        setFile(response.data.image);
        setPreview(response.data.url);
        setTripName(response.data.TripName);
        setTripLocation(response.data.TripLocation);
        setSite(response.data.Site);
        setRating(response.data.Rating);
        setDays(response.data.Days);
        setSuitable(response.data.Suitable);
        setSpecies(response.data.Species);
        setTripAdvise(response.data.TripAdvise);
        setTripIncludes(response.data.TripIncludes);
        setTripExcludes(response.data.TripExcludes);
        setTripItinerary(response.data.TripItinerary);
        setDescription(response.data.Description);
        setDetailedDescription(response.data.DetailedDescription);
        setTripOverview(response.data.TripOverview);
        setMinAge(response.data.MinAge);
        setMinPrice(response.data.MinPrice);
        setSoloPrice(response.data.SoloPrice);
        setShortDescription(response.data.ShortDescription);
      } catch (error) {
        if (error.response) {
          setMsg(error.response.data.msg);
        }
      }
    };
    getTripById();
  }, [id]);

  const loadImage = (e) => {
    const image = e.target.files[0];
    setFile(image);
    setPreview(URL.createObjectURL(image));
  };

  const updateTrip = async (e) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append("file", file);
    formData.append("TripName", TripName);
    formData.append("TripLocation", TripLocation);
    formData.append("Site", Site);
    formData.append("Days", Days);
    formData.append("Rating", Rating);
    formData.append("Suitable", Suitable);
    formData.append("TripAdvise", TripAdvise);
    formData.append("TripIncludes", TripIncludes);
    formData.append("TripExcludes", TripExcludes);
    formData.append("TripItinerary", TripItinerary);
    formData.append("ShortDescription", ShortDescription);
    formData.append("DetailedDescription", DetailedDescription);
    formData.append("TripOverview", TripOverview);
    formData.append("MinAge", MinAge);
    formData.append("SoloPrice", SoloPrice);
    formData.append("CouplePrice", CouplePrice);
    // formData.append("TrendingTrip", TrendingTrip);
    // formData.append("Published", Published);

    try {
      await axios.patch(`http://localhost:5000/trips/${id}`, formData, {
        headers: {
          "Content-type": "multipart/form-data",
        },
      });
      navigate("/trips");
    } catch (error) {
      if (error.response) {
        setMsg(error.response.data.msg);
      }
    }
  };

  return (
    <div className="is-centered pt-5">
      <div className="w-full px-[20px]">
        <form className="grid grid-auto-fit gap-5" onSubmit={updateTrip}>
          {/* Trip Name */}
          <div className="field">
            <label className="label">Trip Name</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={TripName}
                onChange={(e) => setTripName(e.target.value)}
                placeholder="Trip Name"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Trip Location</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={TripLocation}
                onChange={(e) => setTripLocation(e.target.value)}
                placeholder="Location"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Site:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={Site}
                onChange={(e) => setSite(e.target.value)}
                placeholder="National Park or Game Reserve"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Number of Days</label>
            <div className="control">
              <input
                type="number"
                className="input"
                value={Days}
                onChange={(e) => setDays(e.target.value)}
                placeholder="Number of Days"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Suitable for:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={Suitable}
                onChange={(e) => setSuitable(e.target.value)}
                placeholder="Family, Group, Solo, Couple"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Trip Advise</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={TripAdvise}
                onChange={(e) => setTripAdvise(e.target.value)}
                placeholder="Trip Advise"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Trip Includes:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={TripIncludes}
                onChange={(e) => setTripIncludes(e.target.value)}
                placeholder="Trip Includes"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Trip Excludes:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={TripExcludes}
                onChange={(e) => setTripExcludes(e.target.value)}
                placeholder="Trip Excludes"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Trip Itinerary:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={TripItinerary}
                onChange={(e) => setTripItinerary(e.target.value)}
                placeholder="Trip Itinerary"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Short Description:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={ShortDescription}
                onChange={(e) => setShortDescription(e.target.value)}
                placeholder="Short Description"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Detailed Description:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={DetailedDescription}
                onChange={(e) => setDetailedDescription(e.target.value)}
                placeholder="Detailed Description"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Trip Overview:</label>
            <div className="control">
              <input
                type="text"
                className="input"
                value={TripOverview}
                onChange={(e) => setTripOverview(e.target.value)}
                placeholder="Trip Overview"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Minimum Age:</label>
            <div className="control">
              <input
                type="number"
                className="input"
                value={MinAge}
                onChange={(e) => setMinAge(e.target.value)}
                placeholder="Minimum Age"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Solo Price:</label>
            <div className="control">
              <input
                type="number"
                className="input"
                value={SoloPrice}
                onChange={(e) => setSoloPrice(e.target.value)}
                placeholder="Solo Price"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Couple Price:</label>
            <div className="control">
              <input
                type="number"
                className="input"
                value={CouplePrice}
                onChange={(e) => setCouplePrice(e.target.value)}
                placeholder="Couple Price"
              />
            </div>
          </div>

          <div className="field">
            <label className="label">Trending Trip:</label>
            <div className="control">
              <input type="checkbox" name="TrendingTrip" id="TrendingTrip" />
            </div>
          </div>

          <div className="field">
            <label className="label">Published:</label>
            <div className="control">
              <input type="checkbox" name="Publisjed" id="Published" />
            </div>
          </div>

          {/* Trip Image */}

          <div className="field">
            <label className="label">Image</label>
            <div className="">
              <div className="file">
                <label className="file-label">
                  <input
                    type="file"
                    className="file-input"
                    onChange={loadImage}
                  />
                  <span className="file-cta">
                    <span className="file-label">Choose a file...</span>
                  </span>
                </label>
              </div>
            </div>
          </div>

          {preview ? (
            <figure className="w-[50px]">
              <img src={preview} alt="Preview Image" />
            </figure>
          ) : (
            ""
          )}

          <div className="field">
            <div className="control">
              <button type="submit" className="button is-success">
                Update Trip
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  );
};
export default FormEditTrip;
