<?php

namespace dface\ArgumentResolver;

readonly class EnumBackedTypeResolver implements TypeResolver
{

	public function __construct(
		private array $backing_values_map,
		private TypeResolver $backing_resolver
	) {
	}

	public function getName() : string
	{
		return \implode('|', \array_map('json_encode', \array_keys($this->backing_values_map)));
	}

	public function strictResolve(mixed $value) : array
	{
		return $this->convertResolveResult($this->backing_resolver->strictResolve($value), $value);
	}

	public function weakResolve(mixed $value) : array
	{
		return $this->convertResolveResult($this->backing_resolver->weakResolve($value), $value);
	}

	private function convertResolveResult(array $resolve_result, mixed $origin_value) : array
	{
		[$resolvable, $result] = $resolve_result;
		if (!$resolvable) {
			return [false, $result];
		}
		$case = $this->backing_values_map[$result] ?? null;
		if ($case === null) {
			return [false, $this->getName().' expected, '.\json_encode($origin_value).' given'];
		}
		return [true, $case];
	}

}
