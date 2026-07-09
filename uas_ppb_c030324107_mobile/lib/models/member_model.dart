class MemberModel {
  final int id;
  final int userId;
  final String idMember;
  final String nama;
  final String? alamat;
  final String? kota;
  final String? kodepos;
  final String email;
  final String? hp;
  final DateTime? createdAt;
  final DateTime? updatedAt;

  MemberModel({
    required this.id,
    required this.userId,
    required this.idMember,
    required this.nama,
    this.alamat,
    this.kota,
    this.kodepos,
    required this.email,
    this.hp,
    this.createdAt,
    this.updatedAt,
  });

  factory MemberModel.fromJson(Map<String, dynamic> json) {
    return MemberModel(
      id: json['id'] ?? 0,
      userId: json['user_id'] ?? 0,
      idMember: json['id_member'] ?? '',
      nama: json['nama'] ?? '',
      alamat: json['alamat'],
      kota: json['kota'],
      kodepos: json['kodepos'],
      email: json['email'] ?? '',
      hp: json['hp'],
      createdAt: json['created_at'] != null
          ? DateTime.tryParse(json['created_at'])
          : null,
      updatedAt: json['updated_at'] != null
          ? DateTime.tryParse(json['updated_at'])
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'user_id': userId,
      'id_member': idMember,
      'nama': nama,
      'alamat': alamat,
      'kota': kota,
      'kodepos': kodepos,
      'email': email,
      'hp': hp,
    };
  }

  /// Inisial nama untuk avatar (huruf pertama, uppercase)
  String get initials {
    if (nama.isEmpty) return '?';
    return nama[0].toUpperCase();
  }
}
