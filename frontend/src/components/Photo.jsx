import { FALLBACK_FOOD } from "../data/images";
import { cld } from "../utils/cloudinary";

export default function Photo({ src, alt, className = "", loading = "lazy", fallback = FALLBACK_FOOD, width = 1200 }) {
  const handleError = (event) => {
    event.currentTarget.onerror = null;
    event.currentTarget.src = fallback;
  };

  return <img src={src ? cld(src, width) : fallback} alt={alt} loading={loading} onError={handleError} className={className} />;
}