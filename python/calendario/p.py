from fpdf import FPDF
from datetime import date, timedelta

# Dados
inicio = date(2025, 11, 3)  # próxima segunda
num_semanas_restantes = 16
aulas_por_semana = 3
total_aulas = 68
aulas_dadas = 21
aulas_restantes = total_aulas - aulas_dadas
fim = inicio + timedelta(weeks=num_semanas_restantes - 1)

# Gerar lista de datas
datas = [inicio + timedelta(weeks=i) for i in range(num_semanas_restantes)]

# Criar PDF
pdf = FPDF()
pdf.add_page()
pdf.set_font("Helvetica", "B", 16)
pdf.cell(0, 10, "Calendario de Aulas de Sistemas Operativos 2025-2026", ln=True, align="C")


pdf.ln(10)
pdf.set_font("Helvetica", "", 12)
pdf.multi_cell(0, 8,
f"""Resumo:
- Total de aulas: {total_aulas}
- Aulas por semana: {aulas_por_semana}
- Aulas já dadas: {aulas_dadas}
- Aulas restantes: {aulas_restantes}
- Início das aulas: 11/09/2025
- Próxima aula: {inicio.strftime('%d/%m/%Y')}
- Última aula: {fim.strftime('%d/%m/%Y')}
""")

pdf.ln(5)
pdf.set_font("Helvetica", "B", 14)
pdf.cell(0, 10, "Datas das aulas restantes:", ln=True)

pdf.set_font("Helvetica", "", 12)
for i, d in enumerate(datas, 1):
    pdf.cell(0, 8, f"{i:02d}. {d.strftime('%d/%m/%Y')}", ln=True)

# Salvar PDF
pdf.output("Calendario_Aulas_Sistemas_Operativos_2025-2026.pdf")
print("PDF criado: Calendario_Aulas_Sistemas_Operativos_2025-2026.pdf")
