// ТОЧКА ВХОДА RN. ЧТО РЕДАКТИРОВАТЬ:
//  - навигация (react-navigation) и экраны; здесь минимальный пример без навигатора;
//  - setupPlayer() из ./src/player ОДИН раз при старте;
//  - данные бери через ./src/api из Laravel.
import React, { useEffect, useState } from 'react';
import { View, Text, FlatList, Button } from 'react-native';
import { api, Track } from './src/api';
import * as player from './src/player';

export default function App() {
  const [tracks, setTracks] = useState<Track[]>([]);

  useEffect(() => {
    player.setupPlayer();                          // ОДИН раз
    api.listTracks().then(setTracks).catch(() => setTracks([]));
  }, []);

  async function play(track: Track) {
    await player.playTrack(track);                 // фон/экран-off через track-player
  }

  return (
    <View style={{ flex: 1, paddingTop: 40 }}>
      <Text style={{ fontSize: 22, fontWeight: 'bold', padding: 16 }}>My Music</Text>
      <FlatList
        data={tracks}
        keyExtractor={(t) => String(t.id)}
        renderItem={({ item }) => (
          <View style={{ padding: 12, borderBottomWidth: 1, borderColor: '#eee' }}>
            <Text style={{ fontWeight: '600' }}>{item.title}</Text>
            <Text style={{ color: '#666' }}>{item.artist}</Text>
            <Button title="Play" onPress={() => play(item)} />
          </View>
        )}
      />
    </View>
  );
}
