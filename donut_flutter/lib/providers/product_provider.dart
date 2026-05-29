import 'package:flutter/foundation.dart' hide Category;

import '../models/category.dart';
import '../models/product.dart';
import '../services/api_client.dart';

class ProductProvider extends ChangeNotifier {
  ProductProvider(this._apiClient);

  final ApiClient _apiClient;
  final List<Product> _products = [];
  final List<Category> _categories = [];
  bool _isLoading = false;
  String? _error;

  List<Product> get products => List.unmodifiable(_products);
  List<Category> get categories => List.unmodifiable(_categories);
  bool get isLoading => _isLoading;
  String? get error => _error;

  Future<void> loadProducts({String? search}) async {
    _isLoading = true;
    notifyListeners();

    try {
      final query = search == null || search.trim().isEmpty
          ? ''
          : '?search=${Uri.encodeQueryComponent(search.trim())}';
      final response = await _apiClient.getJson('/products$query') as Map<String, dynamic>;
      final data = response['data'] as List<dynamic>;

      _products
        ..clear()
        ..addAll(
          data.map((item) => Product.fromJson(item as Map<String, dynamic>)),
        );
      _error = null;
    } on ApiException catch (exception) {
      _error = exception.message;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> loadCategories() async {
    final response = await _apiClient.getJson('/categories') as Map<String, dynamic>;
    final data = response['data'] as List<dynamic>;

    _categories
      ..clear()
      ..addAll(
        data.map((item) => Category.fromJson(item as Map<String, dynamic>)),
      );
    notifyListeners();
  }

  Future<void> createProduct({
    required String name,
    required String description,
    required double price,
    required int categoryId,
    required String image,
    required bool isFeatured,
  }) async {
    final response = await _apiClient.postJson('/products', {
      'name': name,
      'description': description,
      'price': price,
      'category_id': categoryId,
      'image': image,
      'is_featured': isFeatured,
    }) as Map<String, dynamic>;

    _products.insert(
      0,
      Product.fromJson(response['data'] as Map<String, dynamic>),
    );
    notifyListeners();
  }

  Future<void> updateProduct(
    Product product, {
    required String name,
    required String description,
    required double price,
    required int categoryId,
    required String image,
    required bool isFeatured,
  }) async {
    final response = await _apiClient.putJson('/products/${product.id}', {
      'name': name,
      'description': description,
      'price': price,
      'category_id': categoryId,
      'image': image,
      'is_featured': isFeatured,
    }) as Map<String, dynamic>;

    final index = _products.indexWhere((item) => item.id == product.id);
    if (index != -1) {
      _products[index] = Product.fromJson(response['data'] as Map<String, dynamic>);
      notifyListeners();
    }
  }

  Future<void> deleteProduct(Product product) async {
    await _apiClient.deleteJson('/products/${product.id}');
    _products.removeWhere((item) => item.id == product.id);
    notifyListeners();
  }

  void clear() {
    _products.clear();
    _categories.clear();
    _error = null;
    notifyListeners();
  }
}
