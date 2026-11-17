#include "Calculadora.h"
#include "Util.h"
#include <cmath>
#include <iostream>

using namespace std;

namespace
{
    void Soma()
    {
        double val1, val2;
        cout << "Introduza os 2 valores a somar: " << endl;
        cin >> val1 >> val2;
        cout << val1 << " + " << val2 << " = " << val1 + val2;
    }

    void Subtracao()
    {
        double val1, val2;
        cout << "Introduza os 2 valores a subtrair: " << endl;
        cin >> val1 >> val2;
        cout << val1 << " - " << val2 << " = " << val1 - val2;
    }

    void Multiplicacao()
    {
        double val1, val2;
        cout << "Introduza os 2 valores a multiplicar: " << endl;
        cin >> val1 >> val2;
        cout << val1 << " * " << val2 << " = " << val1 * val2;
    }

    void Divisao()
    {
        double val1, val2;
        cout << "Introduza os 2 valores a dividir: " << endl;
        cin >> val1 >> val2;
        if (val2 == 0)
            cout << "Não é possível dividir por zero!";
        else
            cout << val1 << " / " << val2 << " = " << val1 / val2;
    }

    void RaizQ()
    {
        double val1;
        cout << "Introduza o valor para a raiz quadrada: " << endl;
        cin >> val1;
        if (val1 < 0)
            cout << "Não existe raiz quadrada real de um número negativo!";
        else
            cout << "A raiz é " << sqrt(val1);
    }

    void Potencializar()
    {
        double val1, val2;
        cout << "Introduza a base e o expoente: " << endl;
        cin >> val1 >> val2;
        cout << val1 << " ^ " << val2 << " = " << pow(val1, val2);
    }
}

void Calculadora()
{
    cout << "MENU:" << endl;
    cout << "+------------------------------------+" << endl;
    cout << "| 1: Soma                            |" << endl;
    cout << "| 2: Subtração                       |" << endl;
    cout << "| 3: Multiplicação                   |" << endl;
    cout << "| 4: Divisão                         |" << endl;
    cout << "| 5: Raiz Quadrada                   |" << endl;
    cout << "| 6: Potencialização                 |" << endl;
    cout << "| 7: Sair                            |" << endl;
    cout << "+------------------------------------+" << endl;
    int o;
    do
    {
        cout << "\nOpção: ";
        o = LerOpcao();
        switch (o)
        {
        case 1: Soma(); break;
        case 2: Subtracao(); break;
        case 3: Multiplicacao(); break;
        case 4: Divisao(); break;
        case 5: RaizQ(); break;
        case 6: Potencializar(); break;
        case 7: break;
        default: cout << "Opção inválida!" << endl; break;
        }
        cout << endl;
        if (o != 7)
            Pausar();
    } while (o != 7);
}