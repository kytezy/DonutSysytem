import 'package:flutter/foundation.dart';

import '../models/dashboard_stats.dart';
import '../services/api_client.dart';

class DashboardProvider extends ChangeNotifier {
  DashboardProvider(this._apiClient);

  final ApiClient _apiClient;
  DashboardStats? _stats;
  bool _isLoading = false;
  String? _error;

  DashboardStats? get stats => _stats;
  bool get isLoading => _isLoading;
  String? get error => _error;

  Future<void> load() async {
    _isLoading = true;
    notifyListeners();

    try {
      final response = await _apiClient.getJson('/dashboard') as Map<String, dynamic>;
      _stats = DashboardStats.fromJson(response['data'] as Map<String, dynamic>);
      _error = null;
    } on ApiException catch (exception) {
      _error = exception.message;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  void clear() {
    _stats = null;
    _error = null;
    notifyListeners();
  }
}
