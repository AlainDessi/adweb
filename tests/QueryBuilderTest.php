<?php

use Core\Database\QueryBuilder;
use PHPUnit\Framework\TestCase;

class QueryBuilderTest extends TestCase
{
    public function testBuilderGeneratesSqlForEachLimitCase(): void
    {
        $query = (new QueryBuilder())->from('users');

        $this->assertSame('SELECT * FROM users', $query->builder());
        $this->assertSame('SELECT * FROM users', $query->limit('')->builder());
        $this->assertSame('SELECT * FROM users LIMIT 0', $query->limit('0')->builder());
        $this->assertSame('SELECT * FROM users LIMIT 5', $query->limit('5')->builder());
    }
}
