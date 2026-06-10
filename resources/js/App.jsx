import { Routes, Route } from 'react-router-dom';
import HomePage from './pages/HomePage';
import NotFound from './pages/NotFound';

export default function App() {
    return (
        <Routes>
            <Route path="/"          element={<HomePage />} />
            {/* Routes supplémentaires à ajouter ici */}
            <Route path="*"          element={<NotFound />} />
        </Routes>
    );
}
