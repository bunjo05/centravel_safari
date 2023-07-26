import React, { useEffect, useState } from "react";
import axios from "axios";

const Species = () => {
  const [loading, setLoading] = useState(false);
  const [species, setSpecies] = useState([]);
  const serverURL = "http://localhost:8001";

  useEffect(() => {
    getSpecies();
  }, []);

  const getSpecies = async () => {
    setLoading(true);
    const response = await axios.get(`${serverURL}/api/species`);
    setSpecies(response.data);
    setLoading(false);
  };

  return (
    <div className="pt-[130px]">
      {loading ? (
        <div className="bg-[#] w-full h-screen flex flex-col items-center justify-center">
          <svg
            aria-hidden="true"
            class="inline w-[70px] h-[70px] mr-2 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
            viewBox="0 0 100 101"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
              fill="currentColor"
            />
            <path
              d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
              fill="currentFill"
            />
          </svg>
          <span class="sr-only">Loading...</span>
        </div>
      ) : (
        <div>
          <h1 className="text-center text-[30px] justify-center ">Species</h1>

          <div className="mx-[20px] gap-10">
            {species.map((specie) => (
              <div className="p-[15px] grid grid-auto-fit h-auto md:flex gap-5 my-[20px] rounded-md bg-[#fff] shadow-slate-700 shadow-sm">
                <img
                  className="rounded-md md:w-[250px] flex"
                  src={`${serverURL}/storage/${specie.animalImage}`}
                  alt=""
                />

                <div className="">
                  <h1 className="text-[20px] font-bold">{specie.animalName}</h1>
                  <div className="flex py-[3px]">
                    <h2 className="italic">{specie.animalCategory},</h2>
                    <h2 className=" italic">{specie.animalSubCategory}</h2>
                  </div>
                  <p>{specie.description}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      )}
    </div>
  );
};

export default Species;
