import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import App from './App.jsx';
import '../css/app.css';

const root = document.getElementById('root');
if (root) {
    createRoot(root).render(
        <BrowserRouter>
            <App />
        </BrowserRouter>
    );
}
