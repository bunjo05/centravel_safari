import React from "react";

const Pagination = ({ totalPosts, postsPerPage, setCurrentPage }) => {
  let pages = [];
  for (let i = 1; i <= Math.ceil(totalPosts / postsPerPage); i++) {
    pages.push(i);
  }
  return (
    <div className="text-[20px] mb-[20px] flex gap-10 items-center justify-center">
      {pages.map((page, id) => {
        return (
          <button
            className="bg-[#f3f] px-[15px] py-[5px] rounded-full"
            key={id}
            onClick={() => setCurrentPage(page)}
          >
            {page}
          </button>
        );
      })}
    </div>
  );
};

export default Pagination;
