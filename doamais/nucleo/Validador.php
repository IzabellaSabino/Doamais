<?php
final class Validador
{
    public static function email(string $v): bool
    {
        return (bool) filter_var($v, FILTER_VALIDATE_EMAIL);
    }

    public static function data(string $v, string $formato = 'Y-m-d'): bool
    {
        $d = \DateTime::createFromFormat($formato, $v);
        return $d && $d->format($formato) === $v;
    }

    public static function idade(string $nascimento): int
    {
        return (new \DateTime($nascimento))->diff(new \DateTime('today'))->y;
    }

    /** Só os dígitos de um texto (CPF, CNPJ, telefone). */
    public static function digitos(string $v): string
    {
        return preg_replace('/\D+/', '', $v) ?? '';
    }

    public static function cnpj(string $v): bool
    {
        $c = self::digitos($v);
        if (strlen($c) !== 14 || preg_match('/^(\d)\1{13}$/', $c)) {
            return false;
        }
        foreach ([12, 13] as $n) {
            $pesos = $n === 12 ? [5,4,3,2,9,8,7,6,5,4,3,2] : [6,5,4,3,2,9,8,7,6,5,4,3,2];
            $soma = 0;
            foreach ($pesos as $i => $p) {
                $soma += (int) $c[$i] * $p;
            }
            $dv = $soma % 11 < 2 ? 0 : 11 - $soma % 11;
            if ((int) $c[$n] !== $dv) {
                return false;
            }
        }
        return true;
    }

    public static function cpf(string $v): bool
    {
        $c = self::digitos($v);
        if (strlen($c) !== 11 || preg_match('/^(\d)\1{10}$/', $c)) {
            return false;
        }
        for ($n = 9; $n <= 10; $n++) {
            $soma = 0;
            for ($i = 0; $i < $n; $i++) {
                $soma += (int) $c[$i] * ($n + 1 - $i);
            }
            $dv = ($soma * 10) % 11 % 10;
            if ((int) $c[$n] !== $dv) {
                return false;
            }
        }
        return true;
    }

    /** Telefone brasileiro com DDD: 10 ou 11 dígitos. */
    public static function telefone(string $v): bool
    {
        $n = strlen(self::digitos($v));
        return $n === 10 || $n === 11;
    }
}
