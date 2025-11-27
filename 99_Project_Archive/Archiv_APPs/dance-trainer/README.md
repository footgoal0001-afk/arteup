# Nano OffBeat Dance Trainer

Полноценное приложение для интерактивных микротренировок Cha-Cha и Rumba.

## Стек

- React 18 + TypeScript
- Vite
- TailwindCSS + Framer Motion
- Zustand
- Tone.js (метроном, музыка)
- Three.js + React Three Fiber (3D визуализация)
- Recharts (статистика)

## Быстрый старт

```bash
npm install
npm run dev
```

## Структура проекта

```
dance-trainer/
├── public/
├── src/
│   ├── components/
│   ├── pages/
│   ├── store/
│   ├── services/
│   ├── hooks/
│   ├── utils/
│   ├── styles/
│   └── assets/
└── docs/
```

## Особенности

- Таймер тренировок и визуальный метроном
- Фоновая музыка с адаптацией темпа
- Сохранение прогресса и состояния в localStorage
- Режим «тёмной комнаты» для концентрации
- 3D-схема движения корпуса и видеодемонстрации
- Статистика и система достижений (хранилище подготовлено)

Готово к дальнейшему расширению: голосовые подсказки, PWA service worker, ачивки, система заметок.
