<?php

namespace App\Services;

class ThemeService
{
    /**
     * Get the available themes and their primary color hex (for UI preview).
     */
    public static function getAvailableThemes(): array
    {
        return [
            'blue'    => ['label' => 'Blue Default', 'color' => '#3b82f6'],
            'emerald' => ['label' => 'Emerald Green', 'color' => '#10b981'],
            'rose'    => ['label' => 'Rose Red', 'color' => '#f43f5e'],
            'amber'   => ['label' => 'Amber Yellow', 'color' => '#f59e0b'],
            'violet'  => ['label' => 'Violet Purple', 'color' => '#8b5cf6'],
            'slate'   => ['label' => 'Slate Gray', 'color' => '#64748b'],
        ];
    }

    /**
     * Returns the CSS variables override block based on the selected theme.
     */
    public static function getThemeCssVariables(string $theme): string
    {
        $themes = [
            'emerald' => "
                --primary: 150 60% 40%;
                --primary-50: 150 60% 96%;
                --primary-100: 150 58% 90%;
                --primary-200: 150 55% 82%;
                --primary-300: 150 52% 70%;
                --primary-400: 150 53% 57%;
                --primary-500: 150 56% 48%;
                --primary-600: 150 60% 40%;
                --primary-700: 150 61% 33%;
                --primary-800: 150 58% 27%;
                --primary-900: 150 50% 23%;
                --primary-950: 150 45% 14%;
                --ring: 150 60% 40%;
                --sidebar-bg: 150 60% 20%;
                --sidebar-active: 150 60% 30%;
                --sidebar-hover: 150 50% 26%;
            ",
            'rose' => "
                --primary: 346 65% 45%;
                --primary-50: 346 80% 97%;
                --primary-100: 346 85% 94%;
                --primary-200: 346 88% 88%;
                --primary-300: 346 85% 78%;
                --primary-400: 346 80% 65%;
                --primary-500: 346 75% 55%;
                --primary-600: 346 65% 45%;
                --primary-700: 346 60% 38%;
                --primary-800: 346 55% 32%;
                --primary-900: 346 50% 28%;
                --primary-950: 346 45% 15%;
                --ring: 346 65% 45%;
                --sidebar-bg: 346 60% 20%;
                --sidebar-active: 346 65% 30%;
                --sidebar-hover: 346 55% 26%;
            ",
            'amber' => "
                --primary: 38 92% 50%;
                --primary-50: 38 100% 97%;
                --primary-100: 38 100% 93%;
                --primary-200: 38 100% 86%;
                --primary-300: 38 98% 76%;
                --primary-400: 38 96% 64%;
                --primary-500: 38 92% 50%;
                --primary-600: 38 85% 42%;
                --primary-700: 38 80% 34%;
                --primary-800: 38 75% 28%;
                --primary-900: 38 70% 24%;
                --primary-950: 38 65% 14%;
                --ring: 38 92% 50%;
                --sidebar-bg: 38 60% 25%;
                --sidebar-active: 38 70% 35%;
                --sidebar-hover: 38 60% 30%;
            ",
            'violet' => "
                --primary: 258 65% 50%;
                --primary-50: 258 80% 97%;
                --primary-100: 258 85% 94%;
                --primary-200: 258 88% 88%;
                --primary-300: 258 85% 78%;
                --primary-400: 258 80% 65%;
                --primary-500: 258 75% 55%;
                --primary-600: 258 65% 50%;
                --primary-700: 258 60% 40%;
                --primary-800: 258 55% 32%;
                --primary-900: 258 50% 28%;
                --primary-950: 258 45% 15%;
                --ring: 258 65% 50%;
                --sidebar-bg: 258 60% 22%;
                --sidebar-active: 258 65% 32%;
                --sidebar-hover: 258 55% 28%;
            ",
            'slate' => "
                --primary: 215 16% 47%;
                --primary-50: 210 40% 98%;
                --primary-100: 210 38% 95%;
                --primary-200: 214 32% 91%;
                --primary-300: 213 27% 84%;
                --primary-400: 215 20% 65%;
                --primary-500: 215 16% 47%;
                --primary-600: 215 19% 35%;
                --primary-700: 215 25% 27%;
                --primary-800: 215 28% 22%;
                --primary-900: 217 24% 19%;
                --primary-950: 217 33% 13%;
                --ring: 215 16% 47%;
                --sidebar-bg: 215 25% 20%;
                --sidebar-active: 215 20% 30%;
                --sidebar-hover: 215 15% 26%;
            ",
        ];

        // Return empty string for 'blue' / default, so it falls back to app.css original values
        return $themes[$theme] ?? '';
    }
}
