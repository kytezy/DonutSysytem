import 'category.dart';

class Product {
  const Product({
    required this.id,
    required this.name,
    required this.price,
    required this.categoryId,
    required this.isFeatured,
    this.description,
    this.image,
    this.category,
  });

  final int id;
  final String name;
  final String? description;
  final double price;
  final String? image;
  final int categoryId;
  final bool isFeatured;
  final Category? category;

  factory Product.fromJson(Map<String, dynamic> json) {
    final categoryJson = json['category'];

    return Product(
      id: json['id'] as int,
      name: json['name'] as String? ?? '',
      description: json['description'] as String?,
      price: double.tryParse('${json['price']}') ?? 0,
      image: json['image'] as String?,
      categoryId: json['category_id'] as int? ?? 0,
      isFeatured: json['is_featured'] == true || json['is_featured'] == 1,
      category: categoryJson is Map<String, dynamic>
          ? Category.fromJson(categoryJson)
          : null,
    );
  }
}
