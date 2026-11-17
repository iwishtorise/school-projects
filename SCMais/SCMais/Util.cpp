#include "Util.h"
#include <iostream>
#include <limits>

using namespace std;

int LerOpcao()
{
    int op;
    if (!(cin >> op))
    {
        cin.clear();
        cin.ignore(numeric_limits<streamsize>::max(), '\n');
        return -1;
    }
    return op;
}

void Pausar()
{
    cout << "\nPrima Enter para continuar...";
    cin.ignore(numeric_limits<streamsize>::max(), '\n');
    cin.get();
}