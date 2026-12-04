// КЛИЕНТ LARAVEL API. ЧТО РЕДАКТИРОВАТЬ:
//  - API_BASE: адрес backend (http://10.0.2.2:8000 Android-эмулятор -> localhost хоста; http://127.0.0.1:8000 Windows; ИЛИ твой сервер).
//  - добавь свои методы/поля; auth-заголовок если будет Sanctum.
export const API_BASE = 'http://10.0.2.2:8000/api'; // <— ПОМЕНЯЙ

export type Track = {
  id: number;
  title: string;
  artist?: string | null;
  album?: string | null;
  img?: string | null;
  duration?: number | null;
  file_path: string;
  waveform?: number[] | null;
  genres?: { id: number; name: string }[];
};

export const api = {
  async listTracks(params: { search?: string; genre?: string } = {}): Promise<Track[]> {
    const q = new URLSearchParams(params as Record<string, string>).toString();
    const res = await fetch(`${API_BASE}/tracks?${q}`);
    const json = await res.json();
    return json.data ?? json; // Laravel paginate -> .data
  },

  // URL аудио-потока для react-native-track-player
  streamUrl(trackId: number): string {
    return `${API_BASE}/stream/${trackId}`;
  },
};
