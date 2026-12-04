# Frontend — React Native (Windows + Android)

Это **минимальный аннотированный скелет**. Для реального проекта лучше создать официальным генератором (нужна сеть + Android Studio/Windows SDK):

```bash
# вместо этого каталога:
npx @react-native-community/cli@latest init MusicApp     # RN CLI
# или: npx create-expo-app MusicApp                       # Expo
# Windows target: npx react-native-windows-init           # react-native-windows
```

**Что редактировать (см. комментарии в файлах):**
- `src/api.ts` — `API_BASE` → адрес твоего Laravel backend;
- `src/player.ts` — `react-native-track-player` setup + capabilities (фон/экран-off);
- `App.tsx` — экраны/навигация;
- `android/`, `windows/` — сгенерируются генератором; Android Studio / Windows SDK + Visual Studio.

**Запуск (реальный проект):** `npm install`, `npx react-native run-android`, для Windows `npx react-native run-windows`. Нужны JDK + Android SDK; для iOS не нужно (цель Windows+Android).
