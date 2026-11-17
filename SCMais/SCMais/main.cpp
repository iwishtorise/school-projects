#include <windows.h>
#include <iostream>
#include "Login.h"
#include "Calculadora.h"
#include "SalarioLiquido.h"
#include "Clima.h"
#include "Cronometro.h"
#include "Util.h"

using namespace std;

int main()
{
    SetConsoleOutputCP(CP_UTF8);
    SetConsoleCP(CP_UTF8);
    system("Color F0");

    if (!FazerLogin())
        return 0;

    cout << "BEM VINDO AO SC+!" << endl;
    int op;
    do
    {
        cout << "MENU:" << endl;
        cout << "+---------------------------------------+" << endl;
        cout << "| +-----------------------------------+ |" << endl;
        cout << "| |       1: SALARIO LIQUIDO          | |" << endl;
        cout << "| |        2: CALCULADORA             | |" << endl;
        cout << "| |          3: CLIMA                 | |" << endl;
        cout << "| |        4: CRONOMETRO              | |" << endl;
        cout << "| |          5: SAIR                  | |" << endl;
        cout << "| +-----------------------------------+ |" << endl;
        cout << "+---------------------------------------+" << endl;
        cout << "\nOpção: ";
        op = LerOpcao();
        switch (op)
        {
        case 1: SalarioLiquido(); break;
        case 2: Calculadora(); break;
        case 3: Clima(); break;
        case 4: Cronometro(); break;
        case 5: break;
        default: cout << "Opção inválida!" << endl; break;
        }
        cout << endl;
        if (op != 5)
            Pausar();
    } while (op != 5);

    return 0;
}