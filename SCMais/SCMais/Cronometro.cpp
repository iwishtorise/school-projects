#include "Cronometro.h"
#include <windows.h>
#include <conio.h>
#include <iostream>

using namespace std;

void Cronometro()
{
    int h = 0, m = 0, s = 0;
    while (!_kbhit())
    {
        Sleep(1000);
        s++;
        if (s == 60) { s = 0; m++; }
        if (m == 60) { m = 0; h++; }
        system("cls");
        cout << "\t\tA CONTAR O TEMPO, ele não para:" << endl;
        cout << endl;
        cout << "\t\t\t" << h << " : " << m << " : " << s << endl;
        cout << endl;
        cout << "\t\tPrima qualquer tecla para parar." << endl;
    }
    (void)_getch();
}