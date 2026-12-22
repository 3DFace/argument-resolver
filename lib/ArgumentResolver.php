<?php

namespace dface\ArgumentResolver;

class ArgumentResolver
{

	private array $resolvers = [];

	public function __construct(private readonly TypeResolverFactory $typeResolverFactory)
	{
	}

	/**
	 * @throws \ReflectionException
	 */
	public function getMethodParametersResolver(string $class_name, string $method_name) : MethodParametersResolver
	{
		$k = $class_name.'->'.$method_name;
		if (!isset($this->resolvers[$k])) {
			$method = new \ReflectionMethod($class_name, $method_name);
			$resolver = $this->typeResolverFactory->createMethodResolver($method);
			$this->resolvers[$k] = $resolver;
		}
		return $this->resolvers[$k];
	}

}
