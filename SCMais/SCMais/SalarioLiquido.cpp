#include "SalarioLiquido.h"
#include "Util.h"
#include <iostream>

using namespace std;

namespace
{
    const double ss = 0.11;
    const double SUBSIDIO_REFEICAO = 5.80 * 22;

    struct Escalao
    {
        double limite;
        double taxaIrs;
        double parcelaAbater;
    };

    // Solteiro/a sem filhos ou casado dois titulares (e solteiro/a com filhos,
    // que no programa original usava a mesma tabela).
    const Escalao escaloesSemFilhos[] = {
        { 1175,  0.0000,    0.00 },
        { 1769,  0.0375,   44.07 },
        { 2057,  0.0800,  119.25 },
        { 2408,  0.1065,  173.76 },
        { 3201,  0.1936,  383.44 },
        { 5492,  0.4005, 1045.80 },
        { 20021, 0.4495, 1314.64 },
    };

    // Casado com filhos.
    const Escalao escaloesCasadoFilhos[] = {
        { 1650, 0.0000,    0.00 },
        { 2023, 0.0550,   90.81 },
        { 2441, 0.0625,  105.98 },
        { 3037, 0.0950,  187.75 },
        { 4394, 0.1775,  435.26 },
        { 6687, 0.3484, 1137.87 },
        { 6978, 0.4005, 1534.55 },
    };

    template <size_t N>
    void Calcular(const Escalao (&escaloes)[N])
    {
        double sb;
        cout << "Insira o seu salario base: ";
        cin >> sb;

        // Salários acima do último escalão usam a taxa máxima.
        double taxa = escaloes[N - 1].taxaIrs;
        double abater = escaloes[N - 1].parcelaAbater;
        for (size_t i = 0; i < N; ++i)
        {
            if (sb <= escaloes[i].limite)
            {
                taxa = escaloes[i].taxaIrs;
                abater = escaloes[i].parcelaAbater;
                break;
            }
        }

        double sl = sb - (sb * ss) - (sb * taxa) - abater;
        cout << "Salario base: " << sb << endl;
        cout << "Salario liquido: " << sl << endl;

        cout << "Voce tem direito a subsidio de refeição (y/n <caracteres minusculos>)? ";
        char a;
        cin >> a;
        double total = sl + (a == 'y' ? SUBSIDIO_REFEICAO : 0.0);
        cout << "O seu salario liquido total (com descontos de irs, ss e parcela a abater) é: "
             << total << " euros" << endl;
    }
}

void SalarioLiquido()
{
    cout << "Escolha uma das opcoes: " << endl;
    cout << "1. E solteiro/a sem filhos ou casado dois titulares; " << "\n";
    cout << "2. E solteiro/a e tem filhos; " << "\n";
    cout << "3. E casado e tem filhos; " << "\n";
    cout << "\nOpção: ";
    int op = LerOpcao();
    switch (op)
    {
    case 1: Calcular(escaloesSemFilhos); break;
    case 2: Calcular(escaloesSemFilhos); break;
    case 3: Calcular(escaloesCasadoFilhos); break;
    default: cout << "Opção inválida!" << endl; break;
    }
}