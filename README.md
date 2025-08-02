# GeoHash32 + Leaflet.js Interactive Map

This project demonstrates the integration of the GeoHash32 library with Leaflet.js to create interactive maps for geographic coordinate encoding and visualization.

## 🎯 Features

- **Interactive Map**: Click anywhere to generate geohashes
- **Multiple Precision Levels**: Choose from 3-10 character precision
- **Real-time Encoding/Decoding**: Instant geohash generation and decoding
- **Visual Bounding Boxes**: See the area covered by each geohash
- **Bulk Operations**: Process multiple locations at once
- **Export Capabilities**: Export data as GeoJSON
- **Sample Locations**: Pre-loaded major cities for testing
- **Grid Generation**: Create systematic point grids
- **Statistics Panel**: Track encoding session statistics

## 📁 Files

1. **`demo.html`** - Simple demonstration with basic features
2. **`interactive_map.html`** - Full-featured interactive map
3. **`advanced_map.html`** - Enhanced version with additional tools
4. **`geohash_api.php`** - PHP backend API for GeoHash32 operations

## 🚀 Setup Instructions

### Prerequisites

- XAMPP (or any PHP web server)
- GeoHash32 library installed in the `GeoHash32` folder
- Modern web browser

### Installation

1. **Place files in your web server directory:**
   ```
   c:\xampp\htdocs\mapping\
   ├── GeoHash32/                 # GeoHash32 library
   ├── demo.html                  # Simple demo
   ├── interactive_map.html       # Interactive map
   ├── advanced_map.html          # Advanced features
   └── geohash_api.php           # PHP API backend
   ```

2. **Start your web server (XAMPP):**
   - Start Apache in XAMPP Control Panel
   - Ensure PHP is enabled

3. **Install GeoHash32 dependencies:**
   ```bash
   cd c:\xampp\htdocs\mapping\GeoHash32
   composer install
   ```

### Running the Application

1. **Simple Demo:**
   ```
   http://localhost/mapping/demo.html
   ```

2. **Interactive Map:**
   ```
   http://localhost/mapping/interactive_map.html
   ```

3. **Advanced Map:**
   ```
   http://localhost/mapping/advanced_map.html
   ```

## 🎮 How to Use

### Basic Usage

1. **Generate GeoHashes:**
   - Click anywhere on the map
   - Or enter coordinates manually
   - Choose your desired precision level

2. **Decode GeoHashes:**
   - Enter a geohash in the decode field
   - Click "Decode & Show" to see the location

3. **Explore Samples:**
   - Click "Add Sample Locations" for major cities
   - Use demo buttons for different scenarios

### Advanced Features

1. **Bulk Encoding:**
   - Use the bulk encode feature for multiple locations
   - Format: `lat1,lng1;lat2,lng2;lat3,lng3`

2. **Export Data:**
   - Export your geohash data as GeoJSON
   - Use with other mapping applications

3. **Grid Generation:**
   - Draw a rectangle on the advanced map
   - Automatically generates grid points

## 🔧 API Endpoints

The PHP backend provides several API endpoints:

### Encode Coordinates
```json
POST /geohash_api.php
{
    "action": "encode",
    "lat": 40.7128,
    "lng": -74.0060,
    "precision": 7
}
```

### Decode GeoHash
```json
POST /geohash_api.php
{
    "action": "decode",
    "geohash": "dr5regy"
}
```

### Get GeoHash Information
```json
POST /geohash_api.php
{
    "action": "info",
    "geohash": "dr5regy"
}
```

### Bulk Encoding
```json
POST /geohash_api.php
{
    "action": "bulk_encode",
    "precision": 6,
    "locations": [
        {"lat": 40.7128, "lng": -74.0060, "name": "New York"},
        {"lat": 51.5074, "lng": -0.1278, "name": "London"}
    ]
}
```

## 🎨 Precision Levels

| Characters | Accuracy | Use Case |
|------------|----------|----------|
| 3 chars | ~78 km | Large cities |
| 4 chars | ~20 km | Cities |
| 5 chars | ~2.4 km | Neighborhoods |
| 6 chars | ~610 m | Villages |
| 7 chars | ~76 m | Streets |
| 8 chars | ~19 m | Buildings |
| 9 chars | ~2.4 m | Rooms |
| 10 chars | ~60 cm | Very precise |

## 🌟 Features in Detail

### Interactive Map Features

- **Real-time Encoding**: Click anywhere to generate geohashes
- **Visual Feedback**: Color-coded markers by precision level
- **Bounding Boxes**: See the exact area covered by each geohash
- **Popup Information**: Detailed information for each point
- **Copy to Clipboard**: Easy sharing of geohash codes

### Advanced Tools

- **Drawing Tools**: Draw rectangles to generate point grids
- **Multiple Tile Layers**: OpenStreetMap, Satellite, Terrain
- **Statistics Panel**: Track your encoding session
- **Export Options**: Download data as GeoJSON
- **Keyboard Shortcuts**: Quick access to common functions

### Sample Demonstrations

- **Major Cities**: Pre-loaded coordinates for major world cities
- **Precision Comparison**: See how different precision levels affect accuracy
- **Area Coverage**: Grid-based point generation

## 🔍 Troubleshooting

### Common Issues

1. **"Error generating geohash"**
   - Ensure Apache is running in XAMPP
   - Check that the GeoHash32 library is properly installed
   - Verify `composer install` was run in the GeoHash32 directory

2. **Map not loading**
   - Check internet connection (Leaflet.js loads from CDN)
   - Ensure JavaScript is enabled in your browser

3. **PHP errors**
   - Check XAMPP error logs
   - Ensure PHP extensions are enabled
   - Verify file permissions

### Browser Compatibility

- Modern browsers with JavaScript enabled
- Chrome, Firefox, Safari, Edge (latest versions)
- Mobile browsers supported

## 📊 Performance Notes

- **Bulk Operations**: Limited to prevent browser freezing
- **Grid Generation**: Maximum 50 points per grid
- **Memory Usage**: Optimized for reasonable dataset sizes
- **API Rate Limiting**: Implement if needed for production use

## 🔐 Security Considerations

- Input validation on all API endpoints
- Coordinate range validation
- GeoHash format validation
- Error handling for malformed requests

## 🚀 Future Enhancements

- [ ] Neighbor geohash calculation
- [ ] Heatmap visualization
- [ ] Distance calculations
- [ ] Clustering algorithms
- [ ] Real-time collaboration features
- [ ] Mobile app integration
- [ ] Offline functionality

## 📝 License

This project uses the GeoHash32 library under the MIT License. See the GeoHash32 library documentation for complete license information.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit pull requests or open issues for bugs and feature requests.

## 📞 Support

For support with the GeoHash32 library, please refer to the library documentation or contact the library author.

For issues with this integration, please open an issue in the project repository.
