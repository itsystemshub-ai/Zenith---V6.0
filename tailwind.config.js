import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./vendor/laravel/breeze/stubs/**/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/views/**/*.php",
        "./app/Http/Controllers/**/*.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["League Spartan", ...defaultTheme.fontFamily.sans],
                heading: ["League Spartan", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // ========================================
                // PALETA QSP - Quality Sealing Products
                // Extraída del Logo: "Logo QSP - color.png"
                // ========================================
                qsp: {
                    // Verde Lima QSP - Color Principal Corporativo
                    green: {
                        50: "#F8FCF4",
                        100: "#F0F9E8",
                        200: "#E0F3D0",
                        300: "#C9E8A8",
                        400: "#A4D65E", // Verde Lima QSP - Color Principal
                        500: "#8FC44A",
                        600: "#77A33D",
                        700: "#5F8231",
                        800: "#4A6626",
                        900: "#3D5420",
                        950: "#1F2F12",
                    },
                    // Negro QSP - Texto Principal
                    black: {
                        DEFAULT: "#000000",
                        50: "#F9F9F9",
                        100: "#E8E8E8",
                        200: "#D1D1D1",
                        300: "#B0B0B0",
                        400: "#8A8A8A",
                        500: "#666666",
                        600: "#525252",
                        700: "#424242",
                        800: "#333333",
                        900: "#1A1A1A",
                        950: "#0D0D0D",
                    },
                    // Gris QSP - Degradado del Logo
                    gray: {
                        50: "#FAFAFA",
                        100: "#F5F5F5",
                        200: "#E5E5E5",
                        300: "#D4D4D4",
                        400: "#A3A3A3",
                        500: "#737373",
                        600: "#525252",
                        700: "#404040",
                        800: "#262626",
                        900: "#171717",
                        950: "#0A0A0A",
                    },
                },

                // ========================================
                // ERP ZENITH - Design System Colors
                // Basado en paleta QSP
                // ========================================
                primary: {
                    50: "#F8FCF4",
                    100: "#F0F9E8",
                    200: "#E0F3D0",
                    300: "#C9E8A8",
                    400: "#A4D65E", // Verde Lima QSP
                    500: "#8FC44A",
                    600: "#77A33D",
                    700: "#5F8231",
                    800: "#4A6626",
                    900: "#3D5420",
                    950: "#1F2F12",
                },
                secondary: {
                    50: "#F5F5F5",
                    100: "#E5E5E5",
                    200: "#D4D4D4",
                    300: "#A3A3A3",
                    400: "#737373",
                    500: "#525252",
                    600: "#404040",
                    700: "#262626",
                    800: "#171717",
                    900: "#0A0A0A",
                    950: "#000000",
                },
                accent: {
                    50: "#FEF2F2",
                    100: "#FEE2E2",
                    200: "#FECACA",
                    300: "#FCA5A5",
                    400: "#F87171",
                    500: "#EF4444",
                    600: "#DC2626",
                    700: "#B91C1C",
                    800: "#991B1B",
                    900: "#7F1D1D",
                },
                warning: {
                    50: "#FFF7ED",
                    100: "#FFEDD5",
                    200: "#FED7AA",
                    300: "#FDBA74",
                    400: "#FB923C",
                    500: "#F97316",
                    600: "#EA580C",
                    700: "#C2410C",
                    800: "#9A3412",
                    900: "#7C2D12",
                },
                success: {
                    50: "#F0FDF4",
                    100: "#DCFCE7",
                    200: "#BBF7D0",
                    300: "#86EFAC",
                    400: "#4ADE80",
                    500: "#22C55E",
                    600: "#16A34A",
                    700: "#15803D",
                    800: "#166534",
                    900: "#14532D",
                },
                error: {
                    50: "#FEF2F2",
                    100: "#FEE2E2",
                    200: "#FECACA",
                    300: "#FCA5A5",
                    400: "#F87171",
                    500: "#EF4444",
                    600: "#DC2626",
                    700: "#B91C1C",
                    800: "#991B1B",
                    900: "#7F1D1D",
                },
                // Colores de Superficie
                surface: {
                    DEFAULT: "#FFFFFF",
                    elevated: "#F8FCF4",
                    container: "#F5F7F3",
                    containerHigh: "#E8ECE3",
                    containerLow: "#FAFBF9",
                },
                "on-surface": {
                    DEFAULT: "#0D0D0D",
                    variant: "#525252",
                },
                outline: {
                    DEFAULT: "#D4D4D4",
                    variant: "#E5E5E5",
                },
            },
            borderRadius: {
                card: "1rem",
                "2xl": "1.5rem",
            },
            boxShadow: {
                elevated: "0 10px 15px -3px rgb(0 0 0 / 0.1)",
                raised: "0 4px 6px -1px rgb(0 0 0 / 0.1)",
                glow: "0 0 20px rgba(164, 214, 94, 0.3)",
                "glow-lg": "0 0 40px rgba(164, 214, 94, 0.4)",
            },
            backgroundImage: {
                "gradient-primary":
                    "linear-gradient(135deg, #A4D65E 0%, #77A33D 100%)",
                "gradient-qsp":
                    "linear-gradient(135deg, #F8FCF4 0%, #E0F3D0 100%)",
                "gradient-dark":
                    "linear-gradient(135deg, #1A1A1A 0%, #0D0D0D 100%)",
            },
        },
    },

    plugins: [forms],
};
