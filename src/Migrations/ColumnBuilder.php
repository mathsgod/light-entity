<?php

declare(strict_types=1);

namespace Light\Entity\Migrations;

final class ColumnBuilder
{
    private bool $isNullable = false;
    private bool $isAutoIncrement = false;
    private bool $isPrimaryKey = false;
    private bool $hasDefault = false;
    private mixed $defaultValue = null;
    private ?string $columnType = null;
    private ?string $computedExpression = null;
    private bool $computedStored = false;

    /** @param list<string> $values */
    public function __construct(
        private readonly string $name,
        private readonly string $type,
        private readonly ?int $length = null,
        private readonly ?int $precision = null,
        private readonly ?int $scale = null,
        private readonly array $values = [],
    ) {
        if ($name === '' || str_contains($name, "\0")) {
            throw new \InvalidArgumentException('Column names must be non-empty and contain no NUL bytes.');
        }
        ColumnDefinition::validateType($type, $length, $precision, $scale, $values);
    }

    public function nullable(bool $nullable = true): self
    {
        $this->isNullable = $nullable;
        return $this;
    }

    public function autoIncrement(bool $autoIncrement = true): self
    {
        $this->isAutoIncrement = $autoIncrement;
        return $this;
    }

    public function primaryKey(bool $primaryKey = true): self
    {
        $this->isPrimaryKey = $primaryKey;
        return $this;
    }

    public function defaultValue(mixed $value): self
    {
        $this->hasDefault = true;
        $this->defaultValue = $value;
        return $this;
    }

    public function columnType(string $type): self
    {
        ColumnDefinition::validateColumnType($type);
        $this->columnType = $type;
        return $this;
    }

    /** Define a MySQL generated column with a trusted expression authored in the migration. */
    public function computedSql(string $expression, bool $stored = false): self
    {
        $this->computedExpression = $expression;
        $this->computedStored = $stored;
        return $this;
    }

    public function build(): ColumnDefinition
    {
        return new ColumnDefinition($this->name, $this->type, $this->length,
            $this->isNullable, $this->isAutoIncrement, $this->isPrimaryKey, $this->hasDefault, $this->defaultValue,
            $this->precision, $this->scale, $this->columnType, $this->values,
            $this->computedExpression, $this->computedStored);
    }
}
