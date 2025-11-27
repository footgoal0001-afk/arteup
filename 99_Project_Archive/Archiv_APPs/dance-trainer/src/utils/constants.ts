import type { DancePlan } from './types'

export const CHA_PLAN: DancePlan = {
  id: 'cha',
  name: '20‑мин микротренировка (ча‑ча‑ча)',
  totalMin: 20,
  sections: [
    {
      title: 'Разогрев & мобилити',
      minutes: 3,
      cues: [
        'Шея / лопатки / таз, голеностоп',
        'Быстрые роллы стопы',
        'Акцентируйте late heel drop',
      ],
      details: [
        'Подготовьте суставы сверху вниз: мягкие круги шеи, раскрытие лопаток и пару тазовых наклонов.',
        'Перекаты через голеностоп и быстрые роллы стоп согревают икры и активируют поздний контакт пятки.',
        'Задача — добраться до ощущения пружины в стопе без лишнего напряжения.',
      ],
      timeline: [
        { label: 'Стопы', detail: 'Правая / левая по 5 с', seconds: 20 },
        { label: 'Колени', detail: 'Правая / левая по 5 с', seconds: 20 },
        { label: 'Бёдра', detail: 'Таз по кругу', seconds: 10 },
        { label: 'Центр тела', detail: 'Вперёд/назад + roll', seconds: 20 },
        { label: 'Верхняя грудь', detail: 'Вперёд/назад, влево/вправо', seconds: 20 },
        { label: 'Плечи', detail: 'Правое/левое + круги', seconds: 30 },
        { label: 'Локти', detail: 'Мобилизация суставов', seconds: 10 },
        { label: 'Кисти', detail: 'Правая/левая, 2 направления', seconds: 20 },
        { label: 'Голова', detail: 'Наклоны и круги', seconds: 20 },
        { label: 'Прыжки', detail: 'Мягкие пружинки', seconds: 10 },
      ],
    },
    {
      title: 'Cuban motion ядро',
      minutes: 4,
      cues: [
        'Медленно: settle → release → replace',
        'Счёт: 2&3 4&1',
        'Держим нейтральный таз, гасим «качку» плеч',
      ],
      details: [
        'Работаем в медленном темпе, чувствуем settle в опорной ноге и мягкое release.',
        'Сохраняем противофазу грудной клетки и стабилизируем плечи.',
        'Формируем устойчивую волну корпуса, которую удержим на скорости.',
      ],
      timeline: [
        { label: 'Settle правая', detail: 'Опора и контроль таза', seconds: 30 },
        { label: 'Settle левая', detail: 'Таз нейтрален', seconds: 30 },
        { label: 'Release → replace правая', detail: 'Без провалов корпуса', seconds: 30 },
        { label: 'Release → replace левая', detail: 'Диагональ корпуса', seconds: 30 },
        { label: 'Тазовая волна', detail: 'От стопы к рёбрам', seconds: 30 },
        { label: 'Рёбра противофаза', detail: 'Плечи стабильно', seconds: 30 },
        { label: 'Контроль плеч', detail: 'Плавные отпуски', seconds: 30 },
        { label: 'Счёт 2&3 4&1', detail: 'Комплексное ощущение', seconds: 30 },
      ],
    },
    {
      title: 'Footwork & timing',
      minutes: 4,
      cues: [
        'Lock step fwd/back по 4×8',
        'Счёт: 2&3 4&1',
        'Давление подушечек, колено "brush"',
      ],
      timeline: [
        { label: 'Lock step вперёд', detail: '4×8 под акцент', seconds: 30 },
        { label: 'Lock step назад', detail: 'Линия корпуса', seconds: 30 },
        { label: 'Brush knee', detail: 'Свободная нога собрана', seconds: 30 },
        { label: 'Ball pressure', detail: 'Работа подушечек', seconds: 30 },
        { label: 'Акцент «&»', detail: 'Отрабатываем off-beat', seconds: 30 },
        { label: 'Диагонали корпуса', detail: 'Чистые траектории', seconds: 30 },
        { label: 'Повтор с зеркалом', detail: 'Визуальный контроль', seconds: 30 },
        { label: 'Связка 4×8', detail: 'Сведение элементов', seconds: 30 },
      ],
    },
    {
      title: 'Lead / shape',
      minutes: 4,
      cues: [
        'New York и Spot Turn (парами/соло)',
        'Стабильный рамочный торс',
        'Ротация из корпуса, не из рук',
      ],
      timeline: [
        { label: 'Frame check', detail: 'Ровная рамка', seconds: 30 },
        { label: 'New York левая', detail: 'Импульс от центра', seconds: 30 },
        { label: 'New York правая', detail: 'Сохраняем спираль', seconds: 30 },
        { label: 'Spot Turn вправо', detail: 'Контроль центра', seconds: 30 },
        { label: 'Spot Turn влево', detail: 'Плечи тихие', seconds: 30 },
        { label: 'Torso rotation', detail: 'Волна грудной клетки', seconds: 30 },
        { label: 'Lead через корпус', detail: 'Импульс партнёрше', seconds: 30 },
        { label: 'Комбинация', detail: 'New York + Spot Turn', seconds: 30 },
      ],
    },
    {
      title: 'Комбо под метроном',
      minutes: 3,
      metronome: true,
      cues: [
        '30–60 сек циклы: Basic → Open Hip Twist → Hockey Stick',
        '+5 BPM каждые 30 сек',
        'Сохраняйте off‑beat акценты',
      ],
      timeline: [
        { label: 'Basic 100 BPM', detail: 'Разогреваем связку', seconds: 30 },
        { label: 'Open Hip Twist', detail: 'Чёткая позиция split-cube', seconds: 30 },
        { label: 'Hockey Stick', detail: 'Следим за диагональю', seconds: 30 },
        { label: 'Повтор 105 BPM', detail: 'Сохраняем off-beat', seconds: 30 },
        { label: 'Связка 110 BPM', detail: 'Контроль корпуса', seconds: 30 },
        { label: 'Финиш 115 BPM', detail: 'Качество на скорости', seconds: 30 },
      ],
    },
    {
      title: 'Кулдаун',
      minutes: 2,
      cues: [
        'Икроножные, сгибатели бедра, поясница',
        '3 дыхательных цикла "коробкой"',
      ],
      details: [
        'Медленно вытягиваем икроножные: упор в стену или длинный выпад.',
        'Перекаты тазом назад/вперёд, чтобы отпустить поясницу.',
        'Закончите дыханием “коробкой” 4×4×4×4, верните ЧСС и внимание внутрь корпуса.',
      ],
      timeline: [
        { label: 'Икры', detail: 'Глубокое вытяжение', seconds: 30 },
        { label: 'Сгибатели бедра', detail: 'Выпад с подачей таза', seconds: 30 },
        { label: 'Поясница', detail: 'Roll down / up', seconds: 30 },
        { label: 'Дыхание', detail: '4×4×4×4', seconds: 30 },
      ],
    },
  ],
}

export const RUMBA_PLAN: DancePlan = {
  id: 'rumba',
  name: '20‑мин микротренировка (румба)',
  totalMin: 20,
  sections: [
    {
      title: 'Разогрев',
      minutes: 3,
      cues: ['Медленные наклоны таза', 'Изоляции рёбер'],
      details: [
        'Pelvic tilts вперёд-назад для включения глубоких мышц.',
        'Рёбра рисуют квадрат: вправо-влево-вперёд-назад без движения таза.',
        'Формируем диагональный flow для румбы.',
      ],
      timeline: [
        { label: 'Pelvic tilt', detail: 'Вперёд/назад', seconds: 30 },
        { label: 'Таз по кругу', detail: 'По часовой/против', seconds: 30 },
        { label: 'Рёбра горизонт', detail: 'Вправо-влево', seconds: 30 },
        { label: 'Рёбра вертикаль', detail: 'Вверх-вниз', seconds: 30 },
        { label: 'Диагональ корпуса', detail: 'Slow motion', seconds: 30 },
        { label: 'Дыхание', detail: 'Заземление', seconds: 30 },
      ],
    },
    {
      title: 'Weight transfer drill',
      minutes: 5,
      cues: ['Press line → full weight → check', 'Колено мягкое, пятка "поздно"'],
      timeline: [
        { label: 'Press line правая', detail: 'Удлинение ноги', seconds: 30 },
        { label: 'Press line левая', detail: 'Контроль центра', seconds: 30 },
        { label: 'Full weight правая', detail: 'Плавный перенос', seconds: 30 },
        { label: 'Full weight левая', detail: 'Late heel', seconds: 30 },
        { label: 'Check вперёд', detail: 'Плечи стабильно', seconds: 30 },
        { label: 'Check назад', detail: 'Диагональ корпуса', seconds: 30 },
        { label: 'Late heel drill', detail: 'Пятка опускается последней', seconds: 30 },
        { label: 'Центр тела', detail: 'Диагонали', seconds: 30 },
        { label: 'Ритм 2&3', detail: 'Soft knees', seconds: 30 },
        { label: 'Связка', detail: 'Press → weight → check', seconds: 30 },
      ],
    },
    {
      title: 'Cuban walk',
      minutes: 5,
      cues: ['3×1 мин туда-обратно + 2×30 сек с видео', 'Следите за давлением под big toe'],
      timeline: [
        { label: 'Walk вперёд (правая)', detail: 'Контроль таза', seconds: 30 },
        { label: 'Walk вперёд (левая)', detail: 'Продвижение центра', seconds: 30 },
        { label: 'Walk назад (правая)', detail: 'Стабильное ядро', seconds: 30 },
        { label: 'Walk назад (левая)', detail: 'Смена направления', seconds: 30 },
        { label: 'Видео‑контроль', detail: 'Проверка линий', seconds: 30 },
        { label: 'Walk с зеркалом', detail: 'Фокус на big toe', seconds: 30 },
        { label: 'Free leg slide', detail: 'Brush по полу', seconds: 30 },
        { label: 'Диагонали таза', detail: 'Мягкие спирали', seconds: 30 },
        { label: 'Tempo+', detail: 'Акцент на &', seconds: 30 },
        { label: 'Связка туда-обратно', detail: 'Финиш контроль', seconds: 30 },
      ],
    },
    {
      title: 'Фразы',
      minutes: 5,
      cues: ['Open Hip Twist → Fan → Alemana', 'Пауза на «&» и мягкая рекуперация'],
      timeline: [
        { label: 'Open Hip Twist', detail: 'Lead через центр', seconds: 30 },
        { label: 'Fan выход', detail: 'Контроль линии', seconds: 30 },
        { label: 'Alemana шаг 1', detail: 'Press line', seconds: 30 },
        { label: 'Alemana шаг 2', detail: 'Мягкий pivot', seconds: 30 },
        { label: 'Alemana завершение', detail: 'Пауза на «&»', seconds: 30 },
        { label: 'Связка вместе', detail: 'Партнёрский контакт', seconds: 30 },
        { label: 'Tempo', detail: 'Off-beat акцент', seconds: 30 },
        { label: 'Финишная подача', detail: 'Линия рук', seconds: 30 },
        { label: 'Самостоятельная реп', detail: 'Без партнёра', seconds: 30 },
        { label: 'Полная комбинация', detail: 'Fan → Alemana', seconds: 30 },
      ],
    },
    {
      title: 'Кулдаун',
      minutes: 2,
      cues: ['Длинные вытяжения задней линии', 'Дыхание'],
      timeline: [
        { label: 'Forward fold', detail: 'Мягкие колени', seconds: 30 },
        { label: 'Выпад', detail: 'Сгибатель бедра', seconds: 30 },
        { label: 'Поясница', detail: 'Круги тазом', seconds: 30 },
        { label: 'Дыхание', detail: '4×4×4×4', seconds: 30 },
      ],
    },
  ],
}

// Дополнительные латиноамериканские планы
export const SAMBA_PLAN: DancePlan = {
  id: 'samba',
  name: '20‑мин микротренировка (самба)',
  totalMin: 20,
  sections: [
    {
      title: 'Bounce action & basic',
      minutes: 4,
      cues: ['Natural/basic bounce', 'Качество коленей', 'Плавные ноги'],
      timeline: [
        { label: 'Basic bounce', detail: 'На месте', seconds: 30 },
        { label: 'Basic fwd/back', detail: 'С контролем коленей', seconds: 30 },
        { label: 'Side basic', detail: 'Поддержка корпуса', seconds: 30 },
        { label: 'Promenade runs', detail: 'Давление стопы', seconds: 30 },
      ],
    },
    {
      title: 'Whisks & Botafogos',
      minutes: 4,
      cues: ['Акцент «&»', 'Волна бедра', 'Собранные колени'],
      timeline: [
        { label: 'Whisk L/R', detail: 'Контроль центра', seconds: 30 },
        { label: 'Botafogo L/R', detail: 'Акцент на &', seconds: 30 },
        { label: 'Stationary Samba Walks', detail: 'Давление под подушечкой', seconds: 30 },
        { label: 'Volta', detail: 'Ритм 1a2', seconds: 30 },
      ],
    },
    {
      title: 'Samba walks & rolls',
      minutes: 4,
      cues: ['Постановка стопы', 'Контроль таза', 'Гибкость коленей'],
      timeline: [
        { label: 'Samba Walks', detail: 'Fwd/back', seconds: 30 },
        { label: 'Reverse rolls', detail: 'Плечи стабильно', seconds: 30 },
        { label: 'Corta jaca', detail: 'Мелкий bounce', seconds: 30 },
        { label: 'Combination', detail: 'Walks + rolls', seconds: 30 },
      ],
    },
    {
      title: 'Travelling volta & cruzado',
      minutes: 4,
      cues: ['Стабильный корпус', 'Акцент на &, без завала'],
      timeline: [
        { label: 'Travelling volta', seconds: 30 },
        { label: 'Cruzado walks', seconds: 30 },
        { label: 'Volta + cruzado', seconds: 30 },
        { label: 'Контроль дыхания', seconds: 30 },
      ],
    },
    {
      title: 'Комбо под метроном',
      minutes: 4,
      metronome: true,
      cues: ['Темп 96–104 BPM', 'Гладкая волна корпуса'],
      timeline: [
        { label: 'Комбо 1', detail: 'Whisk → Botafogo', seconds: 30 },
        { label: 'Комбо 2', detail: 'Walks → Voltas', seconds: 30 },
        { label: 'Повтор', detail: 'Чистота на темпе', seconds: 30 },
        { label: 'Финиш', detail: 'Качество + дыхание', seconds: 30 },
      ],
    },
  ],
}

export const PASO_PLAN: DancePlan = {
  id: 'paso',
  name: '20‑мин микротренировка (пасодобль)',
  totalMin: 20,
  sections: [
    {
      title: 'Позиция и марш',
      minutes: 4,
      cues: ['Аппозиция корпуса', 'Сильная линия', 'Собранные лопатки'],
      timeline: [
        { label: 'March basic', detail: 'Стабильный корпус', seconds: 30 },
        { label: 'Appel', detail: 'Чёткий импульс', seconds: 30 },
        { label: 'Chasse', detail: 'Низко, собранно', seconds: 30 },
        { label: 'Sur Place', detail: 'Дыхание + линия', seconds: 30 },
      ],
    },
    {
      title: 'Promenade & Ecarté',
      minutes: 4,
      cues: ['Линия корпуса', 'Сильная опора'],
      timeline: [
        { label: 'Promenade', seconds: 30 },
        { label: 'Ecarté', seconds: 30 },
        { label: 'PP → Ecarté', seconds: 30 },
        { label: 'Финишная линия', seconds: 30 },
      ],
    },
    {
      title: 'Separation & Spins',
      minutes: 4,
      cues: ['Контроль центра', 'Амплитуда рук'],
      timeline: [
        { label: 'Separation', seconds: 30 },
        { label: 'Spin turn', seconds: 30 },
        { label: 'Separation + Spin', seconds: 30 },
        { label: 'Дыхание', seconds: 30 },
      ],
    },
    {
      title: 'Paso lines',
      minutes: 4,
      cues: ['Линии и стопы', 'Работа плеч'],
      timeline: [
        { label: 'Линии 1', seconds: 30 },
        { label: 'Линии 2', seconds: 30 },
        { label: 'Комбинация', seconds: 30 },
        { label: 'Пауза + дыхание', seconds: 30 },
      ],
    },
    {
      title: 'Комбо под метроном',
      minutes: 4,
      metronome: true,
      cues: ['Темп 60–64 BPM', 'Линии + хлесткость'],
      timeline: [
        { label: 'Комбо 1', seconds: 30 },
        { label: 'Комбо 2', seconds: 30 },
        { label: 'Повтор', seconds: 30 },
        { label: 'Финиш', seconds: 30 },
      ],
    },
  ],
}

export const JIVE_PLAN: DancePlan = {
  id: 'jive',
  name: '20‑мин микротренировка (джайв)',
  totalMin: 20,
  sections: [
    {
      title: 'Basic & chasse',
      minutes: 4,
      cues: ['Лёгкие колени', 'Ball‑flat', 'Акцент & a 1'],
      timeline: [
        { label: 'Basic in place', seconds: 30 },
        { label: 'Chasse L/R', seconds: 30 },
        { label: 'Rocks', seconds: 30 },
        { label: 'Basic travel', seconds: 30 },
      ],
    },
    {
      title: 'Kicks & flicks',
      minutes: 4,
      cues: ['Колено вперёд', 'Лёгкая стопа'],
      timeline: [
        { label: 'Flicks L/R', seconds: 30 },
        { label: 'Kicks fwd/back', seconds: 30 },
        { label: 'Flick‑ball‑change', seconds: 30 },
        { label: 'Комбинация', seconds: 30 },
      ],
    },
    {
      title: 'American spin & link',
      minutes: 4,
      cues: ['Стабильная ось', 'Чёткие шаги'],
      timeline: [
        { label: 'Link', seconds: 30 },
        { label: 'American spin', seconds: 30 },
        { label: 'Link + spin', seconds: 30 },
        { label: 'Пауза', seconds: 30 },
      ],
    },
    {
      title: 'Комбо & эндюрэнс',
      minutes: 4,
      cues: ['Чистые колени', 'Дыхание'],
      timeline: [
        { label: 'Комбо 1', seconds: 30 },
        { label: 'Комбо 2', seconds: 30 },
        { label: 'Комбо 3', seconds: 30 },
        { label: 'Эндюрэнс 30с', seconds: 30 },
      ],
    },
    {
      title: 'Финиш под метроном',
      minutes: 4,
      metronome: true,
      cues: ['Темп 168–176 BPM', 'Лёгкость + точность'],
      timeline: [
        { label: 'Комбо', seconds: 30 },
        { label: 'Комбо', seconds: 30 },
        { label: 'Повтор', seconds: 30 },
        { label: 'Финиш', seconds: 30 },
      ],
    },
  ],
}
