%{
#include <stdio.h>
%}

%%
"if"|"else"|"while"|"for"|"int"|"float" { printf("PALABRA_RESERVADA %s\n", yytext); }
[a-zA-Z_][a-zA-Z0-9_]* { printf("IDENTIFICADOR %s\n", yytext); }
[0-9]+                                  { printf("NUMERO %s\n", yytext); }
"+"|"-"|"*"|"/"|"="                     { printf("OPERADOR %s\n", yytext); }
";"|","|"{"|"}"|"\("|"\)"               { printf("SIMBOLO %s\n", yytext); }
[ \t\n]+                                /* ignorar espacios */
.                                       { printf("ERROR %s\n", yytext); }
%%

int yywrap() { return 1; }
int main() { yylex(); return 0; }