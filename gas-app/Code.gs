/**
 * Aplikasi Pemantauan dan Pengawasan Lingkungan Ruangan Rumah Sakit (Google Apps Script)
 * Database: Google Sheets (otomatis dibuat saat pertama kali dijalankan / setupDatabase)
 */

const CFM_TO_M3H = 1.699;

function doGet() {
  ensureDatabase_();
  return HtmlService.createHtmlOutputFromFile('Index')
    .setTitle('K3RS Monitor - Pemantauan Lingkungan RS')
    .setXFrameOptionsMode(HtmlService.XFrameOptionsMode.ALLOWALL)
    .addMetaTag('viewport', 'width=device-width, initial-scale=1');
}

function getSs_() {
  const props = PropertiesService.getScriptProperties();
  let ssId = props.getProperty('SPREADSHEET_ID');
  if (ssId) {
    try {
      return SpreadsheetApp.openById(ssId);
    } catch (e) {
      // jika file terhapus, buat baru
    }
  }
  const ss = SpreadsheetApp.create('K3RS Monitor Database');
  props.setProperty('SPREADSHEET_ID', ss.getId());
  return ss;
}

function ensureDatabase_() {
  const ss = getSs_();
  const schemas = {
    users: ['id', 'name', 'email', 'password', 'role', 'is_active'],
    wards: ['id', 'code', 'name', 'description', 'is_active'],
    ward_standards: ['id', 'ward_id', 'min_lux', 'max_lux', 'min_temp', 'max_temp', 'min_humidity', 'max_humidity', 'max_noise', 'min_ach', 'max_ach', 'min_pressure_pa', 'max_pressure_pa', 'reference', 'effective_from', 'effective_to', 'created_by'],
    rooms: ['id', 'ward_id', 'room_code', 'name', 'building', 'floor', 'length', 'width', 'height', 'volume', 'is_active'],
    instruments: ['id', 'name', 'type', 'brand', 'serial_number', 'certificate_no', 'calibration_date', 'calibration_due', 'is_active'],
    devices: ['id', 'name', 'type', 'length_m', 'width_m', 'radius_m', 'area_m2', 'is_active'],
    measurements: ['id', 'room_id', 'ward_standard_id', 'user_id', 'measured_at', 'room_volume_m3', 'lux_value', 'temp_value', 'humidity_value', 'noise_value', 'pressure_diff_pa', 'airflow_unit', 'airflow_input', 'airflow_m3h', 'ach_value', 'lux_status', 'temp_status', 'humidity_status', 'noise_status', 'ach_status', 'pressure_status', 'compliance_status', 'violations', 'workflow_status', 'verified_by', 'verified_at', 'review_note', 'notes', 'lux_points_json', 'airflow_points_json', 'instrument_ids_json']
  };

  let created = false;
  Object.keys(schemas).forEach(name => {
    let sh = ss.getSheetByName(name);
    if (!sh) {
      sh = ss.insertSheet(name);
      sh.appendRow(schemas[name]);
      created = true;
    }
  });

  if (created || getRows_('users').length === 0) {
    seedInitialData_();
  }
}

function seedInitialData_() {
  if (getRows_('users').length === 0) {
    insertRow_('users', { id: 1, name: 'Administrator K3RS', email: 'admin@rs.test', password: 'password', role: 'admin', is_active: true });
    insertRow_('users', { id: 2, name: 'Verifikator Mutu', email: 'verifikator@rs.test', role: 'verifikator', password: 'password', is_active: true });
    insertRow_('users', { id: 3, name: 'Petugas Lapangan', email: 'petugas@rs.test', password: 'password', role: 'petugas', is_active: true });
    insertRow_('users', { id: 4, name: 'Manajemen RS', email: 'manajemen@rs.test', password: 'password', role: 'manajemen', is_active: true });
  }
  if (getRows_('wards').length === 0) {
    const wards = [
      [1, 'RI', 'Bangsal Rawat Inap', [100, 200, 22, 24, 40, 60, 45, 6, '', '', '']],
      [2, 'ISO', 'Ruang Isolasi', [100, 200, 22, 24, 40, 60, 45, 12, '', '', -2.5]],
      [3, 'OK', 'Ruang Operasi (OK)', [300, 500, 19, 24, 40, 60, 45, 15, 25, 2.5, '']],
      [4, 'ICU', 'ICU / NICU', [200, 300, 22, 23, 40, 60, 45, 6, 12, '', '']]
    ];
    wards.forEach(([id, code, name, v]) => {
      insertRow_('wards', { id, code, name, description: '', is_active: true });
      insertRow_('ward_standards', {
        id, ward_id: id, min_lux: v[0], max_lux: v[1], min_temp: v[2], max_temp: v[3],
        min_humidity: v[4], max_humidity: v[5], max_noise: v[6], min_ach: v[7], max_ach: v[8],
        min_pressure_pa: v[9], max_pressure_pa: v[10],
        reference: 'Permenkes No. 2 Tahun 2023', effective_from: '2026-01-01', effective_to: '', created_by: 1
      });
    });
    insertRow_('rooms', { id: 1, ward_id: 1, room_code: 'RI-001', name: 'Melati 101', building: 'Gedung A', floor: '1', length: 5, width: 4, height: 2.5, volume: 50, is_active: true });
    insertRow_('rooms', { id: 2, ward_id: 3, room_code: 'OK-001', name: 'Kamar Operasi 1', building: 'Gedung Bedah', floor: '2', length: 6, width: 6, height: 3, volume: 108, is_active: true });
    insertRow_('rooms', { id: 3, ward_id: 2, room_code: 'ISO-001', name: 'Isolasi Tekanan Negatif 1', building: 'Gedung B', floor: '1', length: 4.5, width: 4, height: 2.8, volume: 50.4, is_active: true });
  }
  if (getRows_('instruments').length === 0) {
    insertRow_('instruments', { id: 1, name: 'Lux Meter Digital', type: 'lux_meter', brand: 'Extech', serial_number: 'LX-2026-001', certificate_no: 'CAL-001/2026', calibration_date: '2026-01-15', calibration_due: '2027-01-15', is_active: true });
    insertRow_('instruments', { id: 2, name: 'Thermohygrometer', type: 'thermohygrometer', brand: 'Testo', serial_number: 'TH-2026-001', certificate_no: 'CAL-002/2026', calibration_date: '2026-01-15', calibration_due: '2027-01-15', is_active: true });
    insertRow_('instruments', { id: 3, name: 'Anemometer Vane', type: 'anemometer', brand: 'TSI', serial_number: 'AF-2026-001', certificate_no: 'CAL-003/2026', calibration_date: '2026-01-15', calibration_due: '2027-01-15', is_active: true });
  }
}

// --- Helpers Sheet ---
function getRows_(sheetName) {
  const sh = getSs_().getSheetByName(sheetName);
  const values = sh.getDataRange().getValues();
  if (values.length <= 1) return [];
  const headers = values[0];
  return values.slice(1).map((row, idx) => {
    const obj = { _row: idx + 2 };
    headers.forEach((h, i) => obj[h] = row[i]);
    return obj;
  });
}

function nextId_(sheetName) {
  const rows = getRows_(sheetName);
  return rows.length ? Math.max(...rows.map(r => Number(r.id) || 0)) + 1 : 1;
}

function insertRow_(sheetName, data) {
  const sh = getSs_().getSheetByName(sheetName);
  const headers = sh.getRange(1, 1, 1, sh.getLastColumn()).getValues()[0];
  if (!data.id) data.id = nextId_(sheetName);
  sh.appendRow(headers.map(h => data[h] !== undefined && data[h] !== null ? data[h] : ''));
  return data;
}

function updateRow_(sheetName, id, data) {
  const sh = getSs_().getSheetByName(sheetName);
  const values = sh.getDataRange().getValues();
  const headers = values[0];
  const idIdx = headers.indexOf('id');
  for (let r = 1; r < values.length; r++) {
    if (String(values[r][idIdx]) === String(id)) {
      headers.forEach((h, c) => {
        if (data[h] !== undefined) sh.getRange(r + 1, c + 1).setValue(data[h] === null ? '' : data[h]);
      });
      return true;
    }
  }
  return false;
}

function deleteRow_(sheetName, id) {
  const sh = getSs_().getSheetByName(sheetName);
  const values = sh.getDataRange().getValues();
  const idIdx = values[0].indexOf('id');
  for (let r = 1; r < values.length; r++) {
    if (String(values[r][idIdx]) === String(id)) {
      sh.deleteRow(r + 1);
      return true;
    }
  }
  return false;
}

// --- Auth ---
function login(email, password) {
  ensureDatabase_();
  const user = getRows_('users').find(u => u.email === email && String(u.password) === String(password) && (u.is_active === true || u.is_active === 'TRUE'));
  if (!user) throw new Error('Email atau kata sandi salah, atau akun tidak aktif.');
  return { id: user.id, name: user.name, email: user.email, role: user.role };
}

// --- Bootstrap Data ---
function getAppData() {
  ensureDatabase_();
  const wards = getRows_('wards');
  const standards = getRows_('ward_standards');
  const rooms = getRows_('rooms');
  const instruments = getRows_('instruments');
  const devices = getRows_('devices');
  const measurements = getRows_('measurements').reverse();
  const users = getRows_('users').map(u => ({ id: u.id, name: u.name, email: u.email, role: u.role, is_active: u.is_active }));

  return { wards, standards, rooms, instruments, devices, measurements, users };
}

// --- Master: Bangsal & Standar ---
function saveWard(payload) {
  if (payload.id) {
    updateRow_('wards', payload.id, payload);
  } else {
    insertRow_('wards', { code: payload.code.toUpperCase(), name: payload.name, description: payload.description || '', is_active: true });
  }
  return getAppData();
}

function deleteWard(id) {
  deleteRow_('wards', id);
  return getAppData();
}

function publishStandard(payload, userId) {
  const stds = getRows_('ward_standards').filter(s => String(s.ward_id) === String(payload.ward_id) && !s.effective_to);
  const effFrom = new Date(payload.effective_from);
  effFrom.setDate(effFrom.getDate() - 1);
  const prevTo = Utilities.formatDate(effFrom, 'Asia/Jakarta', 'yyyy-MM-dd');
  stds.forEach(s => updateRow_('ward_standards', s.id, { effective_to: prevTo }));

  insertRow_('ward_standards', {
    ward_id: payload.ward_id,
    min_lux: payload.min_lux, max_lux: payload.max_lux,
    min_temp: payload.min_temp, max_temp: payload.max_temp,
    min_humidity: payload.min_humidity, max_humidity: payload.max_humidity,
    max_noise: payload.max_noise,
    min_ach: payload.min_ach, max_ach: payload.max_ach,
    min_pressure_pa: payload.min_pressure_pa, max_pressure_pa: payload.max_pressure_pa,
    reference: payload.reference || '',
    effective_from: payload.effective_from,
    effective_to: '',
    created_by: userId
  });
  return getAppData();
}

// --- Master: Kamar (kode otomatis) ---
function saveRoom(payload) {
  const vol = Number((Number(payload.length) * Number(payload.width) * Number(payload.height)).toFixed(2));
  if (payload.id) {
    updateRow_('rooms', payload.id, {
      ward_id: payload.ward_id, name: payload.name, building: payload.building || '', floor: payload.floor || '',
      length: payload.length, width: payload.width, height: payload.height, volume: vol, is_active: payload.is_active
    });
  } else {
    const ward = getRows_('wards').find(w => String(w.id) === String(payload.ward_id));
    const existing = getRows_('rooms').filter(r => String(r.ward_id) === String(payload.ward_id));
    const code = `${ward.code}-${String(existing.length + 1).padStart(3, '0')}`;
    insertRow_('rooms', {
      ward_id: payload.ward_id, room_code: code, name: payload.name, building: payload.building || '', floor: payload.floor || '',
      length: payload.length, width: payload.width, height: payload.height, volume: vol, is_active: true
    });
  }
  return getAppData();
}

function deleteRoom(id) {
  deleteRow_('rooms', id);
  return getAppData();
}

// --- Master: Alat Ukur ---
function saveInstrument(payload) {
  if (payload.id) {
    updateRow_('instruments', payload.id, payload);
  } else {
    payload.is_active = true;
    insertRow_('instruments', payload);
  }
  return getAppData();
}

function deleteInstrument(id) {
  deleteRow_('instruments', id);
  return getAppData();
}

// --- Master: Perangkat (AC, Exhaust, Kipas Angin) ---
function saveDevice(payload) {
  const len = Number(payload.length_m || 0);
  const wid = Number(payload.width_m || 0);
  const rad = Number(payload.radius_m || 0);
  const area = rad > 0
    ? Number((Math.PI * rad * rad).toFixed(4))
    : Number((len * wid).toFixed(4));

  const record = {
    name: payload.name,
    type: payload.type,
    length_m: len || '',
    width_m: wid || '',
    radius_m: rad || '',
    area_m2: area,
    is_active: true
  };
  if (payload.id) {
    updateRow_('devices', payload.id, record);
  } else {
    insertRow_('devices', record);
  }
  return getAppData();
}

function deleteDevice(id) {
  deleteRow_('devices', id);
  return getAppData();
}

// --- Master: User ---
function saveUser(payload) {
  if (payload.id) {
    const upd = { name: payload.name, email: payload.email, role: payload.role, is_active: payload.is_active };
    if (payload.password) upd.password = payload.password;
    updateRow_('users', payload.id, upd);
  } else {
    insertRow_('users', { name: payload.name, email: payload.email, password: payload.password || 'password', role: payload.role, is_active: true });
  }
  return getAppData();
}

function deleteUser(id) {
  deleteRow_('users', id);
  return getAppData();
}

// --- Pengukuran & ComplianceChecker ---
function activeStandardFor_(wardId, dateStr) {
  const d = dateStr.slice(0, 10);
  const list = getRows_('ward_standards')
    .filter(s => String(s.ward_id) === String(wardId) && String(s.effective_from) <= d && (!s.effective_to || String(s.effective_to) >= d))
    .sort((a, b) => String(b.effective_from).localeCompare(String(a.effective_from)));
  return list[0] || null;
}

function checkParam_(val, min, max) {
  if (val === '' || val === null || val === undefined) return 'NOT_MEASURED';
  const v = Number(val);
  if (min !== '' && min !== null && min !== undefined && v < Number(min)) return 'FAIL';
  if (max !== '' && max !== null && max !== undefined && v > Number(max)) return 'FAIL';
  return 'PASS';
}

function saveMeasurement(payload, userId) {
  const room = getRows_('rooms').find(r => String(r.id) === String(payload.room_id));
  if (!room) throw new Error('Kamar tidak ditemukan.');

  const std = activeStandardFor_(room.ward_id, payload.measured_at);
  if (!std) throw new Error('Belum ada baku mutu yang berlaku untuk bangsal ini pada tanggal tersebut.');

  // Validasi alat ukur
  const instIds = payload.instrument_ids || [];
  if (instIds.length === 0) throw new Error('Pilih minimal 1 alat ukur.');
  const insts = getRows_('instruments');
  const measDate = payload.measured_at.slice(0, 10);
  instIds.forEach(id => {
    const inst = insts.find(i => String(i.id) === String(id));
    if (!inst || !(inst.is_active === true || inst.is_active === 'TRUE')) throw new Error('Alat ukur tidak aktif.');
    if (String(inst.calibration_due) < measDate) throw new Error(`Kalibrasi ${inst.name} sudah kedaluwarsa pada tanggal pengukuran.`);
  });

  // Hitung rata-rata lux
  const luxPts = (payload.lux_points || []).filter(v => v !== '' && v !== null && v !== undefined).map(Number);
  const luxVal = luxPts.length ? Number((luxPts.reduce((a, b) => a + b, 0) / luxPts.length).toFixed(2)) : '';

  // Hitung airflow & ACH
  let airflowM3h = '';
  if (payload.airflow_unit === 'm3h' && payload.airflow_input !== '') {
    airflowM3h = Number(payload.airflow_input);
  } else if (payload.airflow_unit === 'cfm' && payload.airflow_input !== '') {
    airflowM3h = Number((Number(payload.airflow_input) * CFM_TO_M3H).toFixed(2));
  } else if (payload.airflow_unit === 'points' && (payload.airflow_points || []).length) {
    const q = payload.airflow_points.reduce((s, p) => s + (Number(p.velocity_ms || 0) * Number(p.area_m2 || 0) * 3600), 0);
    airflowM3h = Number(q.toFixed(2));
  }
  const vol = Number(room.volume);
  const achVal = airflowM3h !== '' && vol > 0 ? Number((airflowM3h / vol).toFixed(2)) : '';

  // Evaluasi parameter
  const reqPressure = (std.min_pressure_pa !== '' && std.min_pressure_pa !== null) || (std.max_pressure_pa !== '' && std.max_pressure_pa !== null);
  const statuses = {
    lux: checkParam_(luxVal, std.min_lux, std.max_lux),
    temp: checkParam_(payload.temp_value, std.min_temp, std.max_temp),
    humidity: checkParam_(payload.humidity_value, std.min_humidity, std.max_humidity),
    noise: checkParam_(payload.noise_value, '', std.max_noise),
    ach: checkParam_(achVal, std.min_ach, std.max_ach),
    pressure: reqPressure ? checkParam_(payload.pressure_diff_pa, std.min_pressure_pa, std.max_pressure_pa) : 'NOT_REQUIRED'
  };

  const violations = {};
  Object.keys(statuses).forEach(k => {
    if (statuses[k] === 'FAIL') violations[k] = true;
  });

  const vals = Object.values(statuses);
  const overall = vals.includes('FAIL') ? 'TMS' : (vals.includes('NOT_MEASURED') ? 'INCOMPLETE' : 'MS');

  const record = {
    room_id: room.id,
    ward_standard_id: std.id,
    user_id: payload.id ? undefined : userId,
    measured_at: payload.measured_at,
    room_volume_m3: vol,
    lux_value: luxVal,
    temp_value: payload.temp_value ?? '',
    humidity_value: payload.humidity_value ?? '',
    noise_value: payload.noise_value ?? '',
    pressure_diff_pa: payload.pressure_diff_pa ?? '',
    airflow_unit: payload.airflow_unit || '',
    airflow_input: payload.airflow_input ?? '',
    airflow_m3h: airflowM3h,
    ach_value: achVal,
    lux_status: statuses.lux,
    temp_status: statuses.temp,
    humidity_status: statuses.humidity,
    noise_status: statuses.noise,
    ach_status: statuses.ach,
    pressure_status: statuses.pressure,
    compliance_status: overall,
    violations: JSON.stringify(violations),
    workflow_status: 'submitted',
    review_note: '',
    notes: payload.notes || '',
    lux_points_json: JSON.stringify(luxPts),
    airflow_points_json: JSON.stringify(payload.airflow_points || []),
    instrument_ids_json: JSON.stringify(instIds)
  };

  if (payload.id) {
    delete record.user_id;
    updateRow_('measurements', payload.id, record);
  } else {
    insertRow_('measurements', record);
  }
  return getAppData();
}

function verifyMeasurement(id, userId) {
  updateRow_('measurements', id, {
    workflow_status: 'verified',
    verified_by: userId,
    verified_at: Utilities.formatDate(new Date(), 'Asia/Jakarta', 'yyyy-MM-dd HH:mm')
  });
  return getAppData();
}

function rejectMeasurement(id, note) {
  updateRow_('measurements', id, { workflow_status: 'rejected', review_note: note });
  return getAppData();
}

function deleteMeasurement(id) {
  deleteRow_('measurements', id);
  return getAppData();
}
