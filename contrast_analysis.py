import re
from typing import Dict, List, Tuple
import math

# Fonction pour convertir hex en RGB
def hex_to_rgb(hex_color: str) -> Tuple[int, int, int]:
    hex_color = hex_color.lstrip('#')
    if len(hex_color) == 3:
        hex_color = ''.join([c*2 for c in hex_color])
    try:
        return tuple(int(hex_color[i:i+2], 16) for i in (0, 2, 4))
    except:
        return (0, 0, 0)

# Fonction pour convertir RGB en luminance relative
def rgb_to_luminance(r: int, g: int, b: int) -> float:
    def component_luminance(c):
        c = c / 255.0
        if c <= 0.03928:
            return c / 12.92
        else:
            return ((c + 0.055) / 1.055) ** 2.4
    
    return 0.2126 * component_luminance(r) + 0.7152 * component_luminance(g) + 0.0722 * component_luminance(b)

# Fonction pour calculer le ratio de contraste
def contrast_ratio(color1: str, color2: str) -> float:
    rgb1 = hex_to_rgb(color1)
    rgb2 = hex_to_rgb(color2)
    
    lum1 = rgb_to_luminance(*rgb1)
    lum2 = rgb_to_luminance(*rgb2)
    
    lighter = max(lum1, lum2)
    darker = min(lum1, lum2)
    
    return (lighter + 0.05) / (darker + 0.05)

# Extraction des couleurs des CSS
modal_colors = {
    "frontend.css": {
        "modal_background": "#ffffff",  # white
        "modal_overlay": "rgba(0,0,0,0.5)",
        "modal_close_color": "#aaa",
        "modal_close_hover": "#dc3545",  # --voting-danger-color
        "modal_text": "#212121",  # Assumé - couleur de texte sombre
        "vote_status_success_bg": "#232b1b",
        "vote_status_success_text": "#FFD700",
        "vote_status_error_bg": "#2b1b1b", 
        "vote_status_error_text": "#dc3545",
        "confirmation_text": "#6c757d"
    },
    "frontend-modern.css": {
        "modal_background": "#ffffff",  # --md-surface
        "modal_overlay": "rgba(0,0,0,0.6)",
        "modal_close_bg": "rgba(0,0,0,0.1)",
        "modal_close_color": "#212121",  # --md-on-surface
        "modal_text": "#212121",  # --md-on-surface
        "vote_status_success_bg": "rgba(76, 175, 80, 0.1)",
        "vote_status_success_text": "#388e3c",  # --md-success-dark
        "vote_status_error_bg": "rgba(244, 67, 54, 0.1)",
        "vote_status_error_text": "#f44336"  # --md-error
    },
    "frontend-luxury.css": {
        "modal_background": "#2a2a2a",  # linear-gradient(135deg, var(--luxury-bg-medium) 0%, var(--luxury-bg-light) 100%)
        "modal_overlay": "rgba(0, 0, 0, 0.8)",
        "modal_close_bg": "#D4AF37",  # --luxury-gold
        "modal_close_color": "#1a1a1a",  # --luxury-bg-dark
        "modal_text": "#ffffff",  # --luxury-text-white
        "vote_status_success_bg": "#32CD32",  # --luxury-accent-green
        "vote_status_success_text": "#ffffff",
        "vote_status_error_bg": "#DC143C",  # --luxury-accent-red
        "vote_status_error_text": "#ffffff"
    }
}

# Analyse des ratios de contraste
def analyze_contrast(theme_name: str, colors: Dict[str, str]) -> Dict[str, Dict]:
    results = {}
    
    # Conversions des couleurs RGBA en approximation hex pour l'analyse
    color_conversions = {
        "rgba(0,0,0,0.5)": "#808080",  # Approximation overlay
        "rgba(0,0,0,0.6)": "#666666",
        "rgba(0, 0, 0, 0.8)": "#333333",
        "rgba(0,0,0,0.1)": "#e6e6e6",
        "rgba(76, 175, 80, 0.1)": "#e8f5e8",  # Vert très clair
        "rgba(244, 67, 54, 0.1)": "#fde7e7"   # Rouge très clair
    }
    
    # Appliquer les conversions
    converted_colors = {}
    for key, value in colors.items():
        if value in color_conversions:
            converted_colors[key] = color_conversions[value]
        elif value.startswith("rgba"):
            # Extraire RGB et ignorer alpha pour approximation
            match = re.search(r'rgba?\((\d+),\s*(\d+),\s*(\d+)', value)
            if match:
                r, g, b = map(int, match.groups())
                converted_colors[key] = f"#{r:02x}{g:02x}{b:02x}"
            else:
                converted_colors[key] = "#000000"
        else:
            converted_colors[key] = value
    
    # Analyse des combinaisons critiques
    critical_combinations = [
        ("modal_background", "modal_text", "Fond modal vs Texte principal"),
        ("modal_close_bg", "modal_close_color", "Bouton fermer : fond vs texte"),
        ("vote_status_success_bg", "vote_status_success_text", "Message succès : fond vs texte"),
        ("vote_status_error_bg", "vote_status_error_text", "Message erreur : fond vs texte")
    ]
    
    for bg_key, text_key, description in critical_combinations:
        if bg_key in converted_colors and text_key in converted_colors:
            bg_color = converted_colors[bg_key]
            text_color = converted_colors[text_key]
            
            try:
                ratio = contrast_ratio(bg_color, text_color)
                
                # Évaluation WCAG
                if ratio >= 7.0:
                    level = "AAA ✅"
                elif ratio >= 4.5:
                    level = "AA ✅"
                elif ratio >= 3.0:
                    level = "AA Large ⚠️"
                else:
                    level = "ÉCHEC ❌"
                
                results[description] = {
                    "background": bg_color,
                    "text": text_color,
                    "ratio": round(ratio, 2),
                    "level": level,
                    "accessible": ratio >= 4.5
                }
            except Exception as e:
                results[description] = {
                    "background": bg_color,
                    "text": text_color,
                    "ratio": "Erreur",
                    "level": "Erreur de calcul",
                    "accessible": False
                }
    
    return results

# Analyse pour chaque thème
print("=== ANALYSE DES RATIOS DE CONTRASTE - MODALES SYSTÈME DE VOTE ===\n")

all_results = {}
for theme, colors in modal_colors.items():
    print(f"📊 THÈME: {theme.upper()}")
    print("=" * 60)
    
    results = analyze_contrast(theme, colors)
    all_results[theme] = results
    
    for description, data in results.items():
        if data["ratio"] != "Erreur":
            status = "✅ CONFORME" if data["accessible"] else "❌ NON CONFORME"
            print(f"\n🔍 {description}")
            print(f"   Fond: {data['background']} | Texte: {data['text']}")
            print(f"   Ratio: {data['ratio']}:1 | Niveau: {data['level']}")
            print(f"   Status: {status}")
    
    print("\n" + "="*60 + "\n")

# Résumé des problèmes
print("🚨 RÉSUMÉ DES PROBLÈMES DE CONTRASTE")
print("=" * 60)

problems = []
for theme, results in all_results.items():
    theme_problems = []
    for description, data in results.items():
        if not data["accessible"] and data["ratio"] != "Erreur":
            theme_problems.append({
                "description": description,
                "ratio": data["ratio"],
                "background": data["background"],
                "text": data["text"]
            })
    
    if theme_problems:
        problems.append({
            "theme": theme,
            "issues": theme_problems
        })

if problems:
    for theme_data in problems:
        print(f"\n❌ {theme_data['theme'].upper()}")
        for issue in theme_data['issues']:
            print(f"   • {issue['description']}")
            print(f"     Ratio actuel: {issue['ratio']}:1 (minimum requis: 4.5:1)")
            print(f"     Couleurs: {issue['background']} sur {issue['text']}")
else:
    print("\n✅ Aucun problème de contraste critique détecté!")

print(f"\n📋 TOTAL: {len([p for theme_data in problems for p in theme_data['issues']])} problèmes identifiés")