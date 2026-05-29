class DashboardStats {
  const DashboardStats({
    required this.productCount,
    required this.categoryCount,
    required this.orderCount,
    required this.pendingOrderCount,
  });

  final int productCount;
  final int categoryCount;
  final int orderCount;
  final int pendingOrderCount;

  factory DashboardStats.fromJson(Map<String, dynamic> json) {
    return DashboardStats(
      productCount: json['product_count'] as int? ?? 0,
      categoryCount: json['category_count'] as int? ?? 0,
      orderCount: json['order_count'] as int? ?? 0,
      pendingOrderCount: json['pending_order_count'] as int? ?? 0,
    );
  }
}
