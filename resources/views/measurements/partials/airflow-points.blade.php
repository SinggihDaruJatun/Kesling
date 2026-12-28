<div x-show="airflowUnit === 'points'" class="space-y-4">
    <p class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">Masukkan hingga 5 pembacaan kecepatan. Nilai rata-rata digunakan untuk menghitung debit dan ACH. Aliran AC atau kipas yang hanya menyirkulasikan udara tidak selalu merupakan pertukaran udara luar; pastikan metode penilaian sesuai standar yang berlaku.</p>
    <template x-for="(ap, idx) in airflowPoints" :key="idx">
        <div class="space-y-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900 sm:p-5">
            <input type="hidden" :name="`airflow_points[${idx}][id]`" :value="ap.id" :disabled="airflowUnit !== 'points' || !ap.id">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h4 class="text-sm font-semibold text-slate-900 dark:text-slate-100" x-text="`Perangkat ${idx + 1}`"></h4>
                <button type="button" x-show="airflowPoints.length > 1" @click="airflowPoints.splice(idx, 1)" class="rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-rose-600 dark:text-rose-400 dark:hover:bg-slate-800">Hapus perangkat</button>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <input type="hidden" :name="`airflow_points[${idx}][device_type]`" x-model="ap.device_type" :disabled="airflowUnit !== 'points'">
                <label class="space-y-1.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                    <span class="block">Perangkat</span>
                    <select @change="applyDevice(idx, $event.target.value)" :disabled="airflowUnit !== 'points'" class="w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-teal-500 focus:ring-teal-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100">
                        <option value="">-- Pilih Perangkat --</option>
                        <template x-for="d in devices" :key="d.id">
                            <option :value="d.id" x-text="`${d.type}: ${d.name}`"></option>
                        </template>
                    </select>
                </label>
                <label x-show="ap.device_type !== 'fan'" class="space-y-1.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                    <span class="block">Panjang (m)</span>
                    <input x-show="ap.device_type !== 'fan'" type="number" step="0.0001" min="0.0001" max="99" :name="`airflow_points[${idx}][length_m]`" x-model="ap.length_m" :disabled="airflowUnit !== 'points' || ap.device_type === 'fan'" required placeholder="Panjang (m)" aria-label="Panjang (m)" class="w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-teal-500 focus:ring-teal-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100">
                </label>
                <label x-show="ap.device_type !== 'fan'" class="space-y-1.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                    <span class="block">Lebar (m)</span>
                    <input x-show="ap.device_type !== 'fan'" type="number" step="0.0001" min="0.0001" max="99" :name="`airflow_points[${idx}][width_m]`" x-model="ap.width_m" :disabled="airflowUnit !== 'points' || ap.device_type === 'fan'" required placeholder="Lebar (m)" aria-label="Lebar (m)" class="w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-teal-500 focus:ring-teal-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100">
                </label>
                <label x-show="ap.device_type === 'fan'" class="space-y-1.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                    <span class="block">Jari-jari (m)</span>
                    <input x-show="ap.device_type === 'fan'" type="number" step="0.0001" min="0.0001" max="50" :name="`airflow_points[${idx}][radius_m]`" x-model="ap.radius_m" :disabled="airflowUnit !== 'points' || ap.device_type !== 'fan'" required placeholder="Jari-jari (m)" aria-label="Jari-jari (m)" class="w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-teal-500 focus:ring-teal-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100">
                </label>
            </div>
            <div class="space-y-3 border-t border-slate-200 pt-4 dark:border-slate-700">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-sm font-medium text-slate-900 dark:text-slate-100">Pembacaan kecepatan</span>
                    <button type="button" x-show="ap.velocities.length < 5" @click="ap.velocities.push('')" class="rounded-md px-2 py-1 text-xs font-semibold text-teal-700 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:text-teal-400 dark:hover:bg-slate-800">+ Tambah pembacaan</button>
                </div>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="(velocity, velocityIdx) in ap.velocities" :key="velocityIdx">
                        <div class="flex min-w-0 items-center gap-2">
                            <input type="number" step="0.01" min="0" max="30" :name="`airflow_points[${idx}][velocities][${velocityIdx}]`" x-model="ap.velocities[velocityIdx]" :disabled="airflowUnit !== 'points'" required :placeholder="`Kecepatan ${velocityIdx + 1} (m/s)`" :aria-label="`Kecepatan ${velocityIdx + 1} (m/s)`" class="min-w-0 w-full rounded-lg border-slate-300 text-sm text-slate-900 focus:border-teal-500 focus:ring-teal-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100">
                            <button type="button" x-show="ap.velocities.length > 1" @click="ap.velocities.splice(velocityIdx, 1)" class="shrink-0 rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-rose-600 dark:text-rose-400 dark:hover:bg-slate-800">Hapus</button>
                        </div>
                    </template>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300">Rata-rata: <strong class="text-slate-900 dark:text-slate-100" x-text="averageVelocity(ap).toFixed(2) + ' m/s'"></strong></p>
            </div>
        </div>
    </template>
    <button type="button" @click="airflowPoints.push({ device_type: 'ac', velocities: [''], length_m: '', width_m: '', radius_m: '' })" class="inline-flex items-center rounded-lg border border-teal-200 px-3 py-2 text-sm font-semibold text-teal-700 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:border-teal-800 dark:text-teal-400 dark:hover:bg-slate-800">+ Tambah Perangkat</button>
</div>
