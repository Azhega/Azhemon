import './styles/main.css';
import './styles/login.css';
import './styles/teambuilder.css';
import './styles/battle.css';
import './styles/menu.css';
import { GameController } from './controllers/GameController.ts';

document.addEventListener('DOMContentLoaded', () => {
  const gameController = new GameController();
  gameController.initialize();
});
