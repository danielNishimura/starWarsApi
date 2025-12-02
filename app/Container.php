<?php
// app/Container.php
namespace App;

class Container
{
    protected $bindings = [];
    protected $instances = [];

    /**
     * Registra uma 'binding' (amarração): mapeia uma classe ou interface a uma implementação.
     */
    public function bind(string $abstract, $concrete = null)
    {
        // Se a implementação não for fornecida, assume que o 'abstract' é a 'concrete'
        if (is_null($concrete)) {
            $concrete = $abstract;
        }

        // Armazena a forma de construir a classe (o "construtor")
        $this->bindings[$abstract] = $concrete;
    }

    /**
     * Resolve uma instância da classe, injetando suas dependências.
     */
    public function make(string $abstract)
    {
        // 1. Pega o 'construtor' da classe
        $concrete = $this->bindings[$abstract];

        // 2. Se for uma função (callback), executa a função para construir
        if ($concrete instanceof \Closure) {
            return $concrete($this);
        }

        // 3. Se for uma string (nome da classe), resolve as dependências do construtor
        $reflector = new \ReflectionClass($concrete);
        $constructor = $reflector->getConstructor();

        if (is_null($constructor)) {
            // Se não tem construtor, pode ser instanciada diretamente
            return new $concrete;
        }

        // Resolve os argumentos do construtor
        $dependencies = $constructor->getParameters();
        $instances = $this->resolveDependencies($dependencies);

        return $reflector->newInstanceArgs($instances);
    }

    /**
     * Resolve as dependências (depende de outros objetos).
     */
    protected function resolveDependencies(array $dependencies): array
    {
        $resolved = [];
        foreach ($dependencies as $dependency) {
            $type = $dependency->getType();
            if ($type && !$type->isBuiltin()) {
                // Se é uma classe, chama o 'make' recursivamente (Injeção Mágica!)
                $resolved[] = $this->make($type->getName());
            } else {
                // Para tipos primitivos, você precisaria de mais lógica, mas simplificaremos
                throw new \Exception("Cannot resolve primitive type dependency: {$dependency->getName()}");
            }
        }
        return $resolved;
    }
}