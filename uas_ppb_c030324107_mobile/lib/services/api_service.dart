// ignore_for_file: use_null_aware_elements
import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import '../models/member_model.dart';
import '../models/user_model.dart';

class ApiService {
  // Base URL menyesuaikan platform (Web atau Android Emulator)
  static String get baseUrl {
    if (kIsWeb) {
      return 'http://127.0.0.1:8000/api';
    }
    // 10.0.2.2 = localhost di Android Emulator
    return 'http://10.0.2.2:8000/api';
  }

  // ═══════════════════════════════════════════════
  //  HELPER — Headers & Response
  // ═══════════════════════════════════════════════

  /// Header tanpa auth (untuk login/register)
  static Map<String, String> get _headers => {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      };

  /// Header dengan Bearer token (untuk endpoint protected)
  static Map<String, String> _authHeaders(String token) => {
        ..._headers,
        'Authorization': 'Bearer $token',
      };

  /// Parse response JSON dan handle error
  static Map<String, dynamic> _handleResponse(http.Response response) {
    final body = jsonDecode(response.body);

    if (response.statusCode == 401) {
      throw Exception('Unauthorized — Sesi telah berakhir. Silakan login kembali.');
    }

    if (response.statusCode >= 400) {
      final message = body['message'] ?? 'Terjadi kesalahan';
      throw Exception(message);
    }

    return body;
  }

  // ═══════════════════════════════════════════════
  //  1. POST /api/login
  // ═══════════════════════════════════════════════

  /// Login menggunakan email & password.
  /// Returns: { 'token': '...', 'user': UserModel }
  static Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('$baseUrl/login'),
      headers: _headers,
      body: jsonEncode({
        'email': email,
        'password': password,
      }),
    );

    final body = _handleResponse(response);
    final data = body['data'];

    return {
      'token': data['token'] as String,
      'user': UserModel.fromJson(data['user']),
    };
  }

  // ═══════════════════════════════════════════════
  //  2. POST /api/register
  // ═══════════════════════════════════════════════

  /// Registrasi member baru.
  /// Returns: { 'token': '...', 'user': UserModel }
  static Future<Map<String, dynamic>> register({
    required String nama,
    required String email,
    required String password,
    String? alamat,
    String? kota,
    String? kodepos,
    String? hp,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/register'),
      headers: _headers,
      body: jsonEncode({
        'nama': nama,
        'email': email,
        'password': password,
        'password_confirmation': password,
        if (alamat != null) 'alamat': alamat,
        if (kota != null) 'kota': kota,
        if (kodepos != null) 'kodepos': kodepos,
        if (hp != null) 'hp': hp,
      }),
    );

    final body = _handleResponse(response);
    final data = body['data'];

    return {
      'token': data['token'] as String,
      'user': UserModel.fromJson(data['user']),
    };
  }

  // ═══════════════════════════════════════════════
  //  3. POST /api/logout
  // ═══════════════════════════════════════════════

  /// Logout: revoke token di server.
  static Future<void> logout(String token) async {
    final response = await http.post(
      Uri.parse('$baseUrl/logout'),
      headers: _authHeaders(token),
    );

    _handleResponse(response);
  }

  // ═══════════════════════════════════════════════
  //  4. GET /api/members
  // ═══════════════════════════════════════════════

  /// Ambil daftar semua member.
  static Future<List<MemberModel>> getMembers(String token) async {
    final response = await http.get(
      Uri.parse('$baseUrl/members'),
      headers: _authHeaders(token),
    );

    final body = _handleResponse(response);
    final List<dynamic> data = body['data'];

    return data.map((json) => MemberModel.fromJson(json)).toList();
  }

  // ═══════════════════════════════════════════════
  //  5. GET /api/members/{id}
  // ═══════════════════════════════════════════════

  /// Ambil detail satu member berdasarkan ID.
  static Future<MemberModel> getMemberDetail(String token, int id) async {
    final response = await http.get(
      Uri.parse('$baseUrl/members/$id'),
      headers: _authHeaders(token),
    );

    final body = _handleResponse(response);

    return MemberModel.fromJson(body['data']);
  }

  // ═══════════════════════════════════════════════
  //  6. PUT /api/members/{id}
  // ═══════════════════════════════════════════════

  /// Update data member.
  static Future<MemberModel> updateMember(
    String token,
    int id, {
    required String nama,
    String? alamat,
    String? kota,
    String? kodepos,
    String? hp,
  }) async {
    final response = await http.put(
      Uri.parse('$baseUrl/members/$id'),
      headers: _authHeaders(token),
      body: jsonEncode({
        'nama': nama,
        if (alamat != null) 'alamat': alamat,
        if (kota != null) 'kota': kota,
        if (kodepos != null) 'kodepos': kodepos,
        if (hp != null) 'hp': hp,
      }),
    );

    final body = _handleResponse(response);

    return MemberModel.fromJson(body['data']);
  }

  // ═══════════════════════════════════════════════
  //  7. DELETE /api/members/{id}
  // ═══════════════════════════════════════════════

  /// Hapus member (admin only).
  static Future<void> deleteMember(String token, int id) async {
    final response = await http.delete(
      Uri.parse('$baseUrl/members/$id'),
      headers: _authHeaders(token),
    );

    _handleResponse(response);
  }

  // ═══════════════════════════════════════════════
  //  8. GET /api/profile
  // ═══════════════════════════════════════════════

  /// Ambil profil member yang sedang login.
  static Future<Map<String, dynamic>> getProfile(String token) async {
    final response = await http.get(
      Uri.parse('$baseUrl/profile'),
      headers: _authHeaders(token),
    );

    final body = _handleResponse(response);
    final data = body['data'];

    return {
      'user': UserModel.fromJson(data),
      'member': MemberModel.fromJson(data['member']),
    };
  }

  // ═══════════════════════════════════════════════
  //  9. PUT /api/profile
  // ═══════════════════════════════════════════════

  /// Update profil sendiri (tanpa email).
  static Future<MemberModel> updateProfile(
    String token, {
    required String nama,
    String? alamat,
    String? kota,
    String? kodepos,
    String? hp,
  }) async {
    final response = await http.put(
      Uri.parse('$baseUrl/profile'),
      headers: _authHeaders(token),
      body: jsonEncode({
        'nama': nama,
        if (alamat != null) 'alamat': alamat,
        if (kota != null) 'kota': kota,
        if (kodepos != null) 'kodepos': kodepos,
        if (hp != null) 'hp': hp,
      }),
    );

    final body = _handleResponse(response);

    return MemberModel.fromJson(body['data']);
  }
}
