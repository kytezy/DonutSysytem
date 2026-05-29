import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../models/dashboard_stats.dart';
import '../providers/auth_provider.dart';
import '../providers/dashboard_provider.dart';
import 'product_list_screen.dart';
import 'settings_screen.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<DashboardProvider>().load();
    });
  }

  @override
  Widget build(BuildContext context) {
    final user = context.watch<AuthProvider>().user;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Dashboard'),
        actions: [
          IconButton(
            tooltip: 'Settings',
            icon: const Icon(Icons.settings_outlined),
            onPressed: () {
              Navigator.of(context).push(
                MaterialPageRoute(builder: (_) => const SettingsScreen()),
              );
            },
          ),
        ],
      ),
      body: Consumer<DashboardProvider>(
        builder: (context, dashboard, _) {
          return RefreshIndicator(
            onRefresh: dashboard.load,
            child: ListView(
              padding: const EdgeInsets.all(16),
              children: [
                Text(
                  'Hello, ${user?.name ?? 'User'}',
                  style: Theme.of(context).textTheme.headlineSmall,
                ),
                const SizedBox(height: 8),
                Text(
                  user?.isAdmin == true
                      ? 'Admin product and order workspace'
                      : 'Customer ordering workspace',
                  style: Theme.of(context).textTheme.bodyMedium,
                ),
                const SizedBox(height: 20),
                if (dashboard.isLoading && dashboard.stats == null)
                  const Center(child: CircularProgressIndicator())
                else if (dashboard.error != null)
                  Text(
                    dashboard.error!,
                    style: TextStyle(color: Theme.of(context).colorScheme.error),
                  )
                else
                  _StatsGrid(stats: dashboard.stats),
                const SizedBox(height: 20),
                FilledButton.icon(
                  icon: const Icon(Icons.inventory_2_outlined),
                  label: const Text('Products'),
                  onPressed: () {
                    Navigator.of(context).push(
                      MaterialPageRoute(
                        builder: (_) => const ProductListScreen(),
                      ),
                    );
                  },
                ),
                const SizedBox(height: 12),
                OutlinedButton.icon(
                  icon: const Icon(Icons.person_outline),
                  label: const Text('Profile'),
                  onPressed: () {
                    Navigator.of(context).push(
                      MaterialPageRoute(builder: (_) => const SettingsScreen()),
                    );
                  },
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}

class _StatsGrid extends StatelessWidget {
  const _StatsGrid({required this.stats});

  final DashboardStats? stats;

  @override
  Widget build(BuildContext context) {
    final items = [
      _StatItem('Products', stats?.productCount ?? 0, Icons.local_cafe_outlined),
      _StatItem('Categories', stats?.categoryCount ?? 0, Icons.category_outlined),
      _StatItem('Orders', stats?.orderCount ?? 0, Icons.receipt_long_outlined),
      _StatItem('Pending', stats?.pendingOrderCount ?? 0, Icons.timer_outlined),
    ];

    return GridView.builder(
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      itemCount: items.length,
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 2,
        mainAxisSpacing: 12,
        crossAxisSpacing: 12,
        childAspectRatio: 1.35,
      ),
      itemBuilder: (context, index) {
        final item = items[index];
        return Card(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Icon(item.icon),
                Text(
                  '${item.value}',
                  style: Theme.of(context).textTheme.headlineMedium,
                ),
                Text(item.label),
              ],
            ),
          ),
        );
      },
    );
  }
}

class _StatItem {
  const _StatItem(this.label, this.value, this.icon);

  final String label;
  final int value;
  final IconData icon;
}
