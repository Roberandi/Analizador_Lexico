# Analizador Léxico con FLEX + PHP

Este proyecto consiste en un **Analizador Léxico** profesional desarrollado para la asignatura de compiladores. Utiliza **FLEX** para el motor de análisis y una interfaz web moderna construida con **PHP** y **CSS personalizado**.

## Tecnologías Utilizadas
* **FLEX (Fast Lexical Analyzer):** Para la generación del analizador basado en reglas léxicas.
* **C (GCC):** Compilador utilizado para generar el ejecutable nativo.
* **PHP:** Puente de comunicación entre la interfaz web y el ejecutable del sistema.
* **WAMP Server:** Servidor local para el despliegue de la aplicación web.

## Lenguaje Soportado
El analizador reconoce los siguientes componentes léxicos:
* **Palabras Reservadas:** `if`, `else`, `while`, `for`, `int`, `float`.
* **Identificadores:** Nombres de variables que inician con letras o guion bajo.
* **Números:** Constantes numéricas enteras.
* **Operadores:** Aritméticos y de asignación (`+`, `-`, `*`, `/`, `=`).
* **Símbolos:** Delimitadores como `;`, `(`, `)`, `{`, `}`.

## Lógica del Autómata
El motor generado por Flex implementa un **DFA (Autómata Finito Determinista)**. Cada token definido en el archivo `.l` representa un estado de aceptación en el autómata. El analizador recorre el flujo de caracteres, transita entre estados según la entrada y emite un token cuando alcanza un estado final.

### Instalación y Uso
1. Clonar este repositorio en tu carpeta `www` de WAMP.
2. Asegurarse de que el archivo `lexico.exe` tenga permisos de ejecución.
3. Abrir en el navegador: `http://localhost/Analizador_Lexico/index.php`.
4. Escribir código en el editor y presionar "EJECUTAR ANÁLISIS".