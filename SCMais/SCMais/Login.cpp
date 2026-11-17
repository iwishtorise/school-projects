#include "Login.h"
#include "Util.h"
#include <fstream>
#include <iostream>
#include <string>

using namespace std;

namespace
{
    // Ficheiro de contas criado junto ao executável (nome numa linha, senha na seguinte).
    const char* FICHEIRO_CONTAS = "registro.txt";

    bool VerificarConta(const string& nome, const string& senha)
    {
        ifstream ficheiro(FICHEIRO_CONTAS);
        string linha;
        while (getline(ficheiro, linha))
        {
            if (linha == nome && getline(ficheiro, linha) && linha == senha)
                return true;
        }
        return false;
    }

    void RegistarConta()
    {
        string nome, senha;
        cout << "Introduza o nome para a conta: ";
        cin >> nome;
        cout << "Introduza a palavra passe: ";
        cin >> senha;
        ofstream ficheiro(FICHEIRO_CONTAS, ios::app);
        if (ficheiro.is_open())
        {
            ficheiro << nome << '\n' << senha << '\n';
            cout << "Dados de login salvos com sucesso!" << endl;
        }
        else
        {
            cout << "Não foi possível guardar os dados de login." << endl;
        }
    }
}

bool FazerLogin()
{
    while (true)
    {
        cout << "\t \t \t \t Dados de login \t \t \t" << endl;
        cout << endl;
        cout << "Introduza os dados a baixo." << endl;
        cout << "1: Acessar uma conta criada" << endl;
        cout << "2: Fazer o registro" << endl;
        cout << "3: Sair" << endl;
        cout << "\nOpção: ";
        int opcao = LerOpcao();
        switch (opcao)
        {
        case 1:
        {
            string nome, senha;
            cout << "Introduza o nome da conta: ";
            cin >> nome;
            cout << "Introduza a senha: ";
            cin >> senha;
            if (VerificarConta(nome, senha))
            {
                cout << "Conta encontrada!" << endl;
                return true;
            }
            cout << "Conta não encontrada!" << endl;
            break;
        }
        case 2:
            RegistarConta();
            break;
        case 3:
            return false;
        default:
            cout << "Opção inválida!" << endl;
            break;
        }
        cout << endl;
    }
}