import { render, screen } from '@testing-library/react';
import App from './App';
test('renders PVCT navigation', () => { render(<App />); expect(screen.getByText('Matches')).toBeInTheDocument(); expect(screen.getByText('Tournaments')).toBeInTheDocument(); });
