import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:video_player/video_player.dart';
import 'package:chewie/chewie.dart';

class MediaDetailPage extends StatefulWidget {
  final String userId, token;
  final int? profileId;
  final int mediaId;

  const MediaDetailPage({
    Key? key,
    required this.userId,
    required this.profileId,
    required this.token,
    required this.mediaId,
  }) : super(key: key);

  @override
  _MediaDetailPageState createState() => _MediaDetailPageState();
}

class _MediaDetailPageState extends State<MediaDetailPage> {
  Map<String, dynamic>? mediaDetails;
  List<dynamic>? seasons;
  bool isLoading = true;
  String errorMessage = '';
  VideoPlayerController? _videoPlayerController;
  ChewieController? _chewieController;

  @override
  void initState() {
    super.initState();
    _fetchMediaDetails();
  }

  Future<void> _fetchMediaDetails() async {
    try {
      final headers = {'Authorization': 'Bearer ${widget.token}'};
      final responses = await Future.wait([
        http.get(Uri.parse('http://localhost:3000/media/details/${widget.mediaId}'), headers: headers),
        http.get(Uri.parse('http://localhost:3000/media/${widget.mediaId}/seasons'), headers: headers),
      ]);

      if (responses[0].statusCode == 200 && responses[1].statusCode == 200) {
        setState(() {
          mediaDetails = json.decode(responses[0].body);
          seasons = json.decode(responses[1].body);
          isLoading = false;
          _initializeVideoPlayer();
        });
      } else {
        _setError('Erreur lors du chargement des données.');
      }
    } catch (e) {
      _setError('Erreur de connexion: $e');
    }
  }

  void _setError(String message) {
    setState(() {
      errorMessage = message;
      isLoading = false;
    });
  }

  void _initializeVideoPlayer() {
    final videoUrl = mediaDetails?['primary_url'];
    if (videoUrl != null) {
      _videoPlayerController = VideoPlayerController.network(videoUrl)..initialize().then((_) => setState(() {}));
      _chewieController = ChewieController(
        videoPlayerController: _videoPlayerController!,
        autoPlay: true,
        looping: true,
        allowFullScreen: true,
        showControls: true,
      );
    }
  }

  void _playEpisode(Map<String, dynamic> episode) {
    final episodeUrl = episode['episode_url'];
    if (episodeUrl == null) return;

  Future<void> _likeMedia() async {
    await http.post(
      Uri.parse('http://localhost:3000/likes'),
      headers: {'Authorization': 'Bearer ${widget.token}', 'Content-Type': 'application/json'},
      body: jsonEncode({'profile_id': widget.profileId, 'media_id': widget.mediaId}),
    );
  }

  Future<void> _addToWatchlist() async {
    await http.post(
      Uri.parse('http://localhost:3000/watchlist'),
      headers: {'Authorization': 'Bearer ${widget.token}', 'Content-Type': 'application/json'},
      body: jsonEncode({'profile_id': widget.profileId, 'media_id': widget.mediaId}),
    );
  }

  Future<void> _addToFavorites() async {
    await http.post(
      Uri.parse('http://localhost:3000/favorites'),
      headers: {'Authorization': 'Bearer ${widget.token}', 'Content-Type': 'application/json'},
      body: jsonEncode({'profile_id': widget.profileId, 'media_id': widget.mediaId}),
    );
  }

  @override
  void dispose() {
    _videoPlayerController?.dispose();
    _chewieController?.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Détails du Média')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : errorMessage.isNotEmpty || mediaDetails == null
          ? Center(child: Text(errorMessage, style: const TextStyle(color: Colors.red)))
          : _buildContent(),
    );
  }

  Widget _buildContent() {
    return LayoutBuilder(
      builder: (context, constraints) {
        double videoWidth = constraints.maxWidth.clamp(308.0, double.infinity);
        return SingleChildScrollView(
          child: Center(
            child: Column(
              children: [
                if (_chewieController != null && _videoPlayerController != null)
                  SizedBox(
                    width: videoWidth,
                    child: AspectRatio(
                      aspectRatio: _videoPlayerController!.value.aspectRatio,
                      child: Chewie(controller: _chewieController!),
                    ),
                      ),
                      const SizedBox(height: 10),
                      _buildActionButtons(), // Ajout des boutons sous la vidéo
                    ],
                  ),
                const SizedBox(height: 16),
                _buildMediaDetails(),
                if (seasons != null && seasons!.isNotEmpty) _buildSeasonsAndEpisodes(),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _buildActionButtons() {
    return Row(
      mainAxisAlignment: MainAxisAlignment.start,
      children: [
        _buildIconButton(Icons.thumb_up, 'Like', _likeMedia),
        _buildIconButton(Icons.playlist_add, 'Watchlist', _addToWatchlist),
        _buildIconButton(Icons.favorite, 'Favorite', _addToFavorites),
      ],
    );
  }

  Widget _buildIconButton(IconData icon, String label, VoidCallback onPressed) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 8.0),
      child: Column(
        children: [
          IconButton(
            icon: Icon(icon, color: Colors.white),
            onPressed: onPressed,
          ),
          Text(label, style: const TextStyle(color: Colors.white, fontSize: 12)),
        ],
      ),
    );
  }

  Widget _buildMediaDetails() {
    return Card(
      color: Colors.grey[900],
      margin: const EdgeInsets.all(10),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
      child: Padding(
        padding: const EdgeInsets.all(15),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildText(mediaDetails?['media_title'], 25, FontWeight.bold, Colors.white),
            seasons != null && seasons!.isNotEmpty
                ? _buildText('${seasons!.length} saisons', 16, FontWeight.normal, Colors.grey)
                : Container(), // ou null si tu préfères ne rien afficher du tout
            _buildText(mediaDetails?['subtitle'], 18, FontWeight.normal, Colors.white),
            Wrap(
              spacing: 8,
              runSpacing: 5,
              children: [
                _buildTag('+${mediaDetails?['age_limit']}'),
                _buildText(mediaDetails?['release_date']?.substring(0, 4), 15, FontWeight.normal, Colors.white),
                _buildText(mediaDetails?['language'], 15, FontWeight.normal, Colors.white),
                _buildText(mediaDetails?['select_quality'], 15, FontWeight.normal, Colors.white),
              ],
            ),
            _buildText('Réalisateur : ${mediaDetails?['director']}', 15, FontWeight.normal, Colors.grey),
            _buildText('Production : ${mediaDetails?['production']}', 15, FontWeight.normal, Colors.grey),
            _buildText('Description :\n${mediaDetails?['media_description']}', 15, FontWeight.w600, Colors.white),
            // Affiche les détails de l'épisode en cours
            if (mediaDetails?['current_episode'] != null) ...[
              _buildText('Épisode en cours : ${mediaDetails!['current_episode']['title']}', 18, FontWeight.bold, Colors.orange),
              _buildText('Description : ${mediaDetails!['current_episode']['description']}', 15, FontWeight.normal, Colors.white),
              _buildText('Durée : ${mediaDetails!['current_episode']['duration']} min', 15, FontWeight.normal, Colors.grey),
            ]
          ],
        ),
      ),
    );
  }

  Widget _buildText(String? text, double size, FontWeight weight, Color color) {
    return text == null
        ? const SizedBox.shrink()
        : Padding(
      padding: const EdgeInsets.only(bottom: 5),
      child: Text(text, style: TextStyle(color: color, fontSize: size, fontWeight: weight), softWrap: true),
    );
  }

  Widget _buildTag(String? text) {
    return text == null
        ? const SizedBox.shrink()
        : Container(
      decoration: BoxDecoration(color: Colors.orangeAccent, borderRadius: BorderRadius.circular(5)),
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      child: Text(text, style: const TextStyle(color: Colors.black, fontSize: 15, fontWeight: FontWeight.bold)),
    );
  }

  Widget _buildSeasonsAndEpisodes() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: seasons!.map((season) {
        return Card(
          color: Colors.grey[850],
          margin: const EdgeInsets.symmetric(vertical: 5, horizontal: 10),
          child: ExpansionTile(
            title: _buildText('Saison ${season['season_number']} : ${season['season_title'] ?? 'Non disponible'}',
                16, FontWeight.w600, Colors.white),
            children: season['episodes'].map<Widget>((episode) {
              return ListTile(
                title: _buildText('Épisode ${episode['episode_number']} : ${episode['episode_title']}', 15, FontWeight.normal, Colors.white),
                subtitle: _buildText(episode['episode_description'], 14, FontWeight.normal, Colors.grey),
                onTap: () => _playEpisode(episode), // Appelle la fonction au clic
              );
            }).toList(),
          ),
        );
      }).toList(),
    );
  }
}
