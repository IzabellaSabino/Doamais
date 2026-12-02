<?php
/** Perguntas frequentes (texto fixo: não há tabela de FAQ no banco). */
class FaqControlador extends Controlador
{
    private const PERGUNTAS = [
        ['Quem pode doar sangue?', 'Pessoas entre 16 e 69 anos (menores de 18 precisam de autorização do responsável), com mais de 50 kg e boa saúde. A triagem no hemocentro confirma sua aptidão.'],
        ['Com que frequência posso doar?', 'O intervalo mínimo é definido pelo hemocentro e pela legislação vigente. O DoaMais mostra a data estimada da sua próxima doação em "Minhas Doações".'],
        ['Como ganho pontos?', 'Registre sua doação anexando o comprovante. Depois que ele for aprovado, os pontos entram na sua conta e podem ser trocados por cupons de lojas parceiras.'],
        ['Como resgato um cupom de parceiro?', 'Em "Recompensas" ou "Parcerias", clique em Resgatar no cupom desejado. Os pontos são descontados, um código é gerado e fica salvo no seu histórico, com data de validade.'],
        ['Preciso estar em jejum para doar?', 'Não. Evite alimentos gordurosos nas 3 horas anteriores e mantenha-se bem hidratado.'],
        ['Meus dados estão seguros?', 'Sim. Suas informações são usadas apenas para gerenciar sua participação no programa e nunca são vendidas.'],
    ];

    public function listar(): void
    {
        $usuario    = $this->exigirDoador();
        $perguntas  = array_map(static fn(array $p) => ['pergunta' => $p[0], 'resposta' => $p[1]], self::PERGUNTAS);
        $this->visao('faq/listar', ['titulo' => 'FAQ', 'usuario' => $usuario, 'perguntas' => $perguntas]);
    }
}
