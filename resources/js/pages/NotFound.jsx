import { Link } from 'react-router-dom';

export default function NotFound() {
    return (
        <div className="min-h-screen flex flex-col items-center justify-center gap-6 bg-white px-4">
            <h1 className="text-6xl font-extrabold text-orange-500">404</h1>
            <p className="text-xl font-semibold text-gray-700">Page introuvable</p>
            <p className="text-gray-400 text-sm text-center">La page que vous cherchez n'existe pas ou a été déplacée.</p>
            <Link to="/" className="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-full transition-colors">
                Retour à l'accueil
            </Link>
        </div>
    );
}
