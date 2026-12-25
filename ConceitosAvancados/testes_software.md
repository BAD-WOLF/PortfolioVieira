### **Testes de Software: Visão Geral e Importância**

Testes de software são processos indispensáveis no ciclo de vida do desenvolvimento, assegurando que o software entregue atenda aos requisitos e funcione conforme o esperado. Além disso, eles ajudam a identificar e corrigir falhas que poderiam causar problemas no futuro.

#### **Por que testar?**

O objetivo central dos testes é melhorar a qualidade do produto e reduzir os custos associados a falhas. Testes também aumentam a confiança no software, especialmente quando realizado em sistemas críticos, como os encontrados em setores financeiros ou médicos. Estudos demonstram que corrigir um bug em produção é significativamente mais caro do que identificá-lo em fases anteriores.  

---

### **Tipos de Testes de Software**

Os testes de software são divididos em várias categorias com diferentes finalidades. Entre os mais importantes estão:  

1. **Testes de Unidade**  
   Verificam funcionalidades individuais (como funções ou métodos). Por exemplo, um teste de unidade pode validar se uma função de cálculo de imposto retorna o valor esperado.

2. **Testes de Integração**  
   Garantem que diferentes partes do sistema funcionem bem juntas. Este tipo de teste é fundamental para sistemas modulares.

3. **Testes Funcionais**  
   Validam se o sistema atende aos requisitos funcionais descritos nas especificações.

4. **Testes de Regressão**  
   Garantem que alterações recentes no código não introduziram novos problemas. Eles são particularmente importantes em sistemas com desenvolvimento contínuo.

---

### **Diretivas em Testes Automatizados**

Os testes automatizados são frequentemente associados a metodologias modernas de desenvolvimento, como a integração contínua e o desenvolvimento orientado a testes (TDD). Um dos princípios mais importantes é manter um equilíbrio entre testes manuais e automatizados para maximizar a eficiência.

#### Exemplos de ferramentas para automação:
- **Selenium:** Para testes em navegadores.  
- **JUnit:** Para testes de unidade em Java.  
- **Postman:** Para validação de APIs.

---

### **Melhores Práticas**  

Para garantir testes eficazes, siga estas diretrizes:  

1. **Defina objetivos claros:** Entenda o que precisa ser testado e como os resultados serão avaliados.  
2. **Crie cenários de teste relevantes:** Considere os casos de uso mais prováveis e os limites do sistema.  
3. **Automatize sempre que possível:** Reduza o tempo e o esforço associados a testes repetitivos.

---

### **Na prática**

- [Testes no Symfony com PHPUnit](../PHP/Symfony/Desenvolvimento/teste_unidade_funcional.md), a explicação
- [Airport em Symfony](../PHP/Symfony/projetos/airport/tests), testes de unidade e funcionais
- [Calculadora em Python](../Linguagens/Python/projetos/test_calculadora_oop.py), testes com `unittest`

Todos rodam sozinhos a cada push, no [GitHub Actions](../.github/workflows/ci.yml)

---
