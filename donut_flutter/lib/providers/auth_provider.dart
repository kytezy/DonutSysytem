import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../models/app_user.dart';
import '../services/api_client.dart';

class AuthProvider extends ChangeNotifier {
  AuthProvider(this._apiClient);

  static const _tokenKey = 'api_token';

  final ApiClient _apiClient;
  AppUser? _user;
  bool _isBusy = false;
  bool _isRestoring = true;
  String? _error;

  AppUser? get user => _user;
  bool get isBusy => _isBusy;
  bool get isRestoring => _isRestoring;
  bool get isAuthenticated => _user != null;
  String? get error => _error;

  Future<void> restoreSession() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString(_tokenKey);

    if (token == null) {
      _isRestoring = false;
      notifyListeners();
      return;
    }

    _apiClient.token = token;

    try {
      final response = await _apiClient.getJson('/profile') as Map<String, dynamic>;
      _user = AppUser.fromJson(response['data'] as Map<String, dynamic>);
    } catch (_) {
      await prefs.remove(_tokenKey);
      _apiClient.token = null;
    } finally {
      _isRestoring = false;
      notifyListeners();
    }
  }

  Future<void> login(String email, String password) async {
    _setBusy(true);

    try {
      final response = await _apiClient.postJson('/login', {
        'email': email,
        'password': password,
        'device_name': 'donut-flutter',
      }) as Map<String, dynamic>;

      final token = response['token'] as String;
      _apiClient.token = token;
      _user = AppUser.fromJson(response['user'] as Map<String, dynamic>);

      final prefs = await SharedPreferences.getInstance();
      await prefs.setString(_tokenKey, token);
      _error = null;
    } on ApiException catch (exception) {
      _error = exception.message;
      rethrow;
    } finally {
      _setBusy(false);
    }
  }

  Future<void> logout() async {
    _setBusy(true);

    try {
      await _apiClient.postJson('/logout', {});
    } finally {
      final prefs = await SharedPreferences.getInstance();
      await prefs.remove(_tokenKey);
      _apiClient.token = null;
      _user = null;
      _setBusy(false);
    }
  }

  void _setBusy(bool value) {
    _isBusy = value;
    notifyListeners();
  }
}
