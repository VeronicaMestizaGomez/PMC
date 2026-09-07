<div align="center">

#  PMC

### Plataforma Web para la Gestión, Seguimiento y Revisión del PMC

**Arquitectura · Desarrollo · Implementación**

### Verónica Mestiza Gómez

`Software Developer · 2026`

---


**2026 Verónica Mestiza Gómez**

</div>

---

#  Presentación

La **Plataforma Web PMC** es un sistema institucional desarrollado con el propósito de centralizar, organizar y dar seguimiento a los procesos relacionados con el PMC.

La plataforma integra en un mismo entorno las actividades correspondientes a las **escuelas participantes**, los **revisores responsables del análisis de los informes** y el **administrador encargado de configurar y supervisar el funcionamiento general del sistema**.

El sistema permite gestionar información institucional de las escuelas, establecer un diagnóstico inicial que funciona como línea base, administrar preguntas, habilitar periodos de captura, recopilar informes, realizar procesos de revisión, registrar observaciones y conservar un histórico de la información generada.

La plataforma fue diseñada bajo un esquema de **control de acceso basado en roles**, permitiendo establecer diferentes niveles de permisos de acuerdo con las responsabilidades de cada usuario.

Los tres perfiles principales del sistema son:

- 🏫 **Escuela**
- 🔎 **Revisor**
- ⚙️ **Administrador**

Cada perfil cuenta con funcionalidades específicas y acceso limitado a las operaciones correspondientes a su función dentro del PMC.

---

#  Objetivo

El objetivo principal de la **Plataforma Web PMC** es proporcionar una herramienta digital para facilitar la gestión, recopilación, revisión, seguimiento y conservación de la información generada durante las diferentes etapas del PMC.

El sistema busca centralizar el proceso y reducir la dependencia de mecanismos manuales o dispersos mediante una plataforma que permita:

- Gestionar las escuelas participantes.
- Administrar revisores.
- Mantener actualizada la información institucional.
- Crear y administrar preguntas.
- Establecer diagnósticos iniciales.
- Generar una línea base para cada escuela.
- Habilitar periodos de captura.
- Permitir el llenado de informes.
- Mantener los informes sin modificaciones después de su envío.
- Facilitar la revisión de informes.
- Registrar observaciones.
- Conservar información histórica.
- Publicar materiales de apoyo y lineamientos.
- Mantener un control interno de los usuarios.

---

#  Alcance

La plataforma contempla un entorno web centralizado que permite gestionar el ciclo completo de información relacionado con el PMC.

El sistema integra tres perfiles principales:

```text
                         ┌──────────────────────────┐
                         │       PLATAFORMA PMC     │
                         │   Sistema Institucional  │
                         └────────────┬─────────────┘
                                      │
                         ┌────────────▼────────────┐
                         │        LOGIN            │
                         └────────────┬────────────┘
                                      │
              ┌───────────────────────┼───────────────────────┐
              │                       │                       │
              ▼                       ▼                       ▼
       ┌──────────────┐       ┌──────────────┐       ┌──────────────┐
       │  ESCUELA     │       │  REVISOR   │         │  ADMIN       │
       ├──────────────┤       ├──────────────┤       ├──────────────┤
       │ Diagnóstico  │       │ Pendientes   │       │ Escuelas     │
       │ Línea base   │       │ Revisión     │       │ Revisores    │
       │ Informes     │       │ Observaciones│       │ Preguntas    │
       │ Consulta     │       │ Revisados    │       │ Periodos     │
       │ Impresión    │       │              │       │ Materiales   │
       └──────────────┘       └──────────────┘       │ Histórico    │
                                                     └──────────────┘
