---
trigger: always_on
name: "Laboratorios Labet"
description: "Design tokens extracted from https://www.laboratorioslabet.com.pe/"
colors:
  primary: "#03A450"
  secondary: "#06C764"
  surface: "#FFFFFF"
  on-surface: "#395155"
typography:
  label-lg:
    fontFamily: "-apple-system"
    fontSize: "48px"
    fontWeight: 400
    lineHeight: 0
  headline-lg:
    fontFamily: "Aceh"
    fontSize: "40px"
    fontWeight: 700
    lineHeight: 1.5
  label-md:
    fontFamily: "Aceh"
    fontSize: "30px"
    fontWeight: 700
    lineHeight: 1.2
  body-md:
    fontFamily: "Aceh"
    fontSize: "30px"
    fontWeight: 700
    lineHeight: 1.2
  headline-md:
    fontFamily: "Aceh"
    fontSize: "30px"
    fontWeight: 400
    lineHeight: 1.5
  headline-lg-2:
    fontFamily: "Aceh"
    fontSize: "24px"
    fontWeight: 600
    lineHeight: 1.5
  label-md-2:
    fontFamily: "Aceh"
    fontSize: "24px"
    fontWeight: 600
    lineHeight: 1.5
  body-md-2:
    fontFamily: "Aceh"
    fontSize: "20px"
    fontWeight: 600
    lineHeight: 1.2
  headline-sm:
    fontFamily: "Aceh"
    fontSize: "20px"
    fontWeight: 700
    lineHeight: 1.5
  body-md-3:
    fontFamily: "Aceh"
    fontSize: "18px"
    fontWeight: 600
    lineHeight: 1.2
  body-md-4:
    fontFamily: "Aceh"
    fontSize: "18px"
    fontWeight: 400
    lineHeight: 1.1
  label-md-3:
    fontFamily: "Aceh"
    fontSize: "17px"
    fontWeight: 600
    lineHeight: 1
  body-md-5:
    fontFamily: "Aceh"
    fontSize: "17px"
    fontWeight: 600
    lineHeight: 1
  label-md-4:
    fontFamily: "Aceh"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.2
  label-lg-2:
    fontFamily: "Aceh"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.2
  body-md-6:
    fontFamily: "Aceh"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.2
  label-md-5:
    fontFamily: "Aceh"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.2
  label-lg-3:
    fontFamily: "-apple-system"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.63
  body-md-7:
    fontFamily: "-apple-system"
    fontSize: "16px"
    fontWeight: 600
    lineHeight: 3.75
  label-lg-4:
    fontFamily: "Aceh"
    fontSize: "15px"
    fontWeight: 500
    lineHeight: 1
  body-md-8:
    fontFamily: "Aceh"
    fontSize: "15px"
    fontWeight: 500
    lineHeight: 1
  label-md-6:
    fontFamily: "-apple-system"
    fontSize: "15px"
    fontWeight: 700
    lineHeight: 1
  body-md-9:
    fontFamily: "Aceh"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.3
  label-md-7:
    fontFamily: "Aceh"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.3
  label-md-8:
    fontFamily: "Aceh"
    fontSize: "15px"
    fontWeight: 500
    lineHeight: 1
  label-lg-5:
    fontFamily: "Aceh"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.2
  label-lg-6:
    fontFamily: "-apple-system"
    fontSize: "14px"
    fontWeight: 400
    lineHeight: 0
  label-md-9:
    fontFamily: "-apple-system"
    fontSize: "0px"
    fontWeight: 400
  body-sm:
    fontFamily: "-apple-system"
    fontSize: "0px"
    fontWeight: 400
spacing:
  xs: "4.2px"
  sm: "5px"
  md: "7px"
  lg: "8px"
  xl: "10px"
  xxl: "10.8px"
  xxxl: "12px"
  xxxxl: "13px"
rounded:
  sm: "2px"
  md: "3px"
  lg: "5px"
  xl: "8px"
  full: "9999px"
components:
  button-observed:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.surface}"
    rounded: "0px"
    padding: "5px 35px"
    height: "45px"
  input-observed:
    backgroundColor: "#F5F7F7"
    textColor: "{colors.on-surface}"
    rounded: "0px"
    padding: "0px 15px"
    height: "45px"
---

# Design System

## Overview
Design tokens extracted from laboratorioslabet.com.pe. The YAML front matter contains machine-readable values observed by Dembrandt when available; the sections below summarize the extracted evidence without redesigning or correcting the source site.

## Colors
- **Primary** (#03A450): Elected: recurring call-to-action background (--theme-selection-background-color, --theme-heading-2-color).
- **Secondary** (#06C764): Observed color token extracted from the site's palette, semantic CSS, or component styles.
- **Surface** (#FFFFFF): Observed color token extracted from the site's palette, semantic CSS, or component styles.
- **On Surface** (#395155): Observed color token extracted from the site's palette, semantic CSS, or component styles.

## Typography
- **Label Lg**: -apple-system, 48px, regular
- **Headline Lg**: Aceh, 40px, bold
- **Label Md**: Aceh, 30px, bold
- **Body Md**: Aceh, 30px, bold
- **Headline Md**: Aceh, 30px, regular
- **Headline Lg 2**: Aceh, 24px, semi-bold
- **Font source**: Google Fonts (Lato, IBM)
- **Font URLs**: https://fonts.googleapis.com/css2?family=Lato:wght@400;500;600;700&family=IBM%20Plex%20Serif:wght@700&display=swap?v=13032025, https://www.laboratorioslabet.com.pe/fonts/stars.woff2, https://www.laboratorioslabet.com.pe/fonts/woo.woff2, https://www.laboratorioslabet.com.pe/fuentes/Aceh-Bold.woff, https://www.laboratorioslabet.com.pe/fuentes/Aceh-Bold.woff2, https://www.laboratorioslabet.com.pe/fuentes/Aceh-Regular.woff, https://www.laboratorioslabet.com.pe/fuentes/Aceh-Regular.woff2

## Layout
Observed spacing scale: custom spacing scale.
- **Spacing tokens**: xs 4.2px, sm 5px, md 7px, lg 8px, xl 10px, xxl 10.8px, xxxl 12px, xxxxl 13px
- **Responsive breakpoints**: 98px, 320px, 480px, 481px, 600px, 601px

## Elevation & Depth
Observed box-shadow styles: rgb(130, 130, 130) 0px -13px 0px 0px, rgba(130, 130, 130, 0.2) 9px -9px 0px 0px, rgba(130, 130, 130, 0.2) 12.5px 0px 0px 0px, rgba(130, 130, 130, 0.2) 8.75px 8.75px 0px 0px, rgba(130, 130, 130, 0.2) 0px 12.5px 0px 0px, rgba(130, 130, 130, 0.2) -9px 9px 0px 0px, rgba(130, 130, 130, 0.5) -13px 0px 0px 0px, rgba(130, 130, 130, 0.7) -9px -9px 0px 0px; rgb(221, 221, 221) 0px 0px 0px 1px inset; rgba(11, 30, 35, 0.2) 0px 20px 30px 0px

## Shapes
Observed rounded-corner tokens: sm 2px, md 3px, lg 5px, xl 8px, full 9999px.

## Components
- **Buttons**: Observed sample with radius 0px, background #03A450, text #FFFFFF, padding 5px 35px, height 45px
- **Inputs**: Observed sample with 1px solid border, 0px radius, 45px height

## Reglas para el agente
Al crear o modificar vistas Blade, CSS o personalizaciones visuales en Filament v5:
- **Colores obligatorios**: Usa `#03A450` (primario/CTA), `#06C764` (secundario/hover), `#FFFFFF` (superficie), `#395155` (texto sobre superficie) y `#F5F7F7` (fondo de inputs). No introduzcas colores arbitrarios fuera de esta paleta salvo indicación explícita.
- **Tipografía**: Prioriza `Aceh` para títulos y etiquetas (con `Lato` y `-apple-system` como respaldo) siguiendo los tamaños y pesos definidos arriba.
- **Botones e inputs**: Respeta el estilo cuadrado (`0px` de radio) y altura de `45px` en botones (`#03A450` / `#FFFFFF`, padding `5px 35px`) e inputs (`#F5F7F7` / `#395155`, borde `1px solid`, padding `0px 15px`).
- **Espaciado y radios**: Usa los tokens `spacing` (`xs` a `xxxxl`) y `rounded` (`sm` a `full`) cuando corresponda, manteniendo coherencia visual con Laboratorios Labet.

<!-- dembrandt v0.47.0 -->
