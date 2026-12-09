import { FaMartiniGlassCitrus } from "react-icons/fa6";
import Button from "../../../components/Button";

// Top of the club page: title, welcome and two shortcuts.
export default function ClubHero() {
  return (
    <section id="home" className="bg-cream py-16 text-center">
      <div className="container-x">
        <span className="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-linear-to-br from-flame to-accent text-3xl text-white shadow-lg shadow-brand/25">
          <FaMartiniGlassCitrus aria-hidden="true" />
        </span>
        <p className="mt-6 font-script text-2xl text-brand">Night Out</p>
        <h1 className="mt-1 font-heading text-4xl font-bold text-ink sm:text-5xl">Our Club</h1>
        <p className="mx-auto mt-4 max-w-2xl text-gray-600">
          Great music, great company and nights worth remembering. See what is on and reserve your table online.
        </p>
        <div className="mt-8 flex flex-wrap justify-center gap-3">
          <a href="#events"><Button fullWidth={false} className="rounded-full">See Upcoming Events</Button></a>
          <a href="#reserve"><Button variant="outline" fullWidth={false} className="rounded-full">Reserve a Table</Button></a>
        </div>
      </div>
    </section>
  );
}
