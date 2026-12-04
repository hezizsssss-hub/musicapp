/* =====================================================================
   waveform.c — анализ аудио -> JSON.  ЧТО РЕДАКТИРОВАТЬ:
     - buckets (argv[1]): сколько пиков на вывод (форма для UI);
     - входной формат: СЫРОЙ PCM s16le MONO 44100 из stdin/файла. НЕ парсить MP3/FLAC здесь.
   КОМПИЛЯЦИЯ (нужен C-компилятор; на Windows gcc/clang/MSVC, на этой машине НЕ установлен):
     gcc -O2 -o waveform waveform.c -lm          (MSYS2/MinGW; Linux)
     cl waveform.c                               (MSVC)
   ПАЙПЛАЙН (нужен ffmpeg; на этой машине НЕ установлен):
     ffmpeg -i track.flac -f s16le -ac 1 -ar 44100 - | ./waveform 100
   ВЫВОД JSON: {"samples":N,"peak":0.xxxx,"rms":0.xxxx,"wave":[...]}
     samples -> duration = samples/44100 ; peak/rms -> громкость; wave -> форма.
   Интеграция с Laravel: Symfony Process / очередь (см. TrackController TODO).
   ===================================================================== */
#include <stdio.h>
#include <stdint.h>
#include <stdlib.h>
#include <math.h>   /* sqrt */

#ifdef _WIN32
#  include <io.h>      /* _setmode */
#  include <fcntl.h>   /* _O_BINARY */
#endif

int main(int argc, char **argv) {
    int buckets = argc > 1 ? atoi(argv[1]) : 100;
    if (buckets < 1) buckets = 1;

#ifdef _WIN32
    /* КРИТИЧНО на Windows: stdin в БИНАРНЫЙ режим, иначе 0x1A (Ctrl-Z) обрывает чтение PCM */
    _setmode(_fileno(stdin), _O_BINARY);
#endif

    int16_t *buf = NULL;
    size_t n = 0, cap = 0, r;
    int16_t tmp[4096];

    /* прочитать все int16-сэмплы */
    while ((r = fread(tmp, sizeof(int16_t), 4096, stdin)) > 0) {
        if (n + r > cap) { cap = (n + r) * 2 + 4096; buf = realloc(buf, cap * sizeof(int16_t)); }
        for (size_t i = 0; i < r; i++) buf[n++] = tmp[i];
    }

    double peak = 0.0, sumsq = 0.0;
    for (size_t i = 0; i < n; i++) {
        double s = buf[i] / 32768.0;                 /* -1..1 */
        if (s < 0) s = -s;
        if (s > peak) peak = s;
        sumsq += s * s;
    }
    double rms = n ? sqrt(sumsq / n) : 0.0;

    printf("{\"samples\":%zu,\"peak\":%.4f,\"rms\":%.4f,\"wave\":[", n, peak, rms);
    size_t per = n ? (n + (size_t)buckets - 1) / (size_t)buckets : 1;
    for (int b = 0; b < buckets; b++) {
        size_t start = (size_t)b * per, end = start + per;
        if (end > n) end = n;
        double m = 0.0;
        for (size_t i = start; i < end; i++) {
            double s = buf[i] / 32768.0; if (s < 0) s = -s; if (s > m) m = s;
        }
        printf("%s%.4f", b ? "," : "", m);
    }
    printf("]}\n");

    free(buf);
    return 0;
}
