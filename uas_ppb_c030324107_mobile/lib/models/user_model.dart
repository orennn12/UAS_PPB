import 'member_model.dart';

class UserModel {
  final int id;
  final String name;
  final String email;
  final String role;
  final MemberModel? member;

  UserModel({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
    this.member,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      id: json['id'] ?? 0,
      name: json['name'] ?? '',
      email: json['email'] ?? '',
      role: json['role'] ?? 'member',
      member: json['member'] != null
          ? MemberModel.fromJson(json['member'])
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'role': role,
    };
  }

  bool get isAdmin => role == 'admin';
  bool get isMember => role == 'member';
}
