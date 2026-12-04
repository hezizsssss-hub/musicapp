// ФОНОВЫЙ ПЛЕЕР react-native-track-player. ЧТО РЕДАКТИРОВАТЬ:
//  - setupPlayer(): capabilities (play/pause/next/seek...) + notification/lockscreen;
//  - Android: разрешения + сервис; iOS не нужен (цель Windows+Android);
//  - offline: локальный путь файла вместо URL;
//  - очередь/shuffle/repeat через API трек-плеера.
// В реальном проекте установи `react-native-track-player` и раскомментируй.
import type { Track as TrackData } from './api';

export async function setupPlayer() {
  // import TrackPlayer, { Capability } from 'react-native-track-player';
  // await TrackPlayer.setupPlayer();
  // await TrackPlayer.updateOptions({
  //   capabilities: [Capability.Play, Capability.Pause, Capability.SkipToNext, Capability.SkipToPrevious, Capability.SeekTo],
  //   compactCapabilities: [Capability.Play, Capability.Pause],
  // });
}

export async function playTrack(track: TrackData & { streamUrl?: string }) {
  // import TrackPlayer from 'react-native-track-player';
  // await TrackPlayer.reset();
  // await TrackPlayer.add({
  //   id: String(track.id),
  //   url: track.streamUrl ?? `http://10.0.2.2:8000/api/stream/${track.id}`, // ПОМЕНЯЙ backend
  //   title: track.title,
  //   artist: track.artist ?? undefined,
  //   artwork: track.img ?? undefined,
  // });
  // await TrackPlayer.play();
}
