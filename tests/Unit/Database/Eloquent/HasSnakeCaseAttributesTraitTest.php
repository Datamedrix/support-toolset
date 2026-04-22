<?php

declare(strict_types=1);

namespace DMX\Support\Tests\Unit\Database\Eloquent;

use Illuminate\Support\Str;
use PHPUnit\Framework\TestCase;
use DMX\Support\Tests\Mocks\HasSnakeCaseAttributesTraitMock;

class HasSnakeCaseAttributesTraitTest extends TestCase
{
    /**
     * Test.
     */
    public function testMethodGetAttribute(): void
    {
        $testObj = new HasSnakeCaseAttributesTraitMock();
        $testObj->setDateFormat('Y-m-d H:i:s');
        $data = [
            'id' => rand(100, 999),
            'first_name' => 'FName' . rand(100, 999),
            'last_name' => 'LName' . rand(100, 999),
            'email' => 'name' . rand(100, 999) . '@example.com',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $testObj->fill($data);

        $this->assertEquals($data['id'], $testObj->getAttribute('id'));
        $this->assertEquals($data['email'], $testObj->getAttribute('email'));

        $this->assertEquals($data['first_name'], $testObj->getAttribute('first_name'));
        $this->assertEquals($data['first_name'], $testObj->getAttribute('firstName'));
        $this->assertEquals($testObj->getAttribute('first_name'), $testObj->getAttribute('firstName'));

        $this->assertEquals($data['last_name'], $testObj->getAttribute('last_name'));
        $this->assertEquals($data['last_name'], $testObj->getAttribute('lastName'));
        $this->assertEquals($testObj->getAttribute('last_name'), $testObj->getAttribute('lastName'));

        $this->assertEquals($data['created_at'], $testObj->getAttribute('created_at'));
        $this->assertEquals($data['created_at'], $testObj->getAttribute('createdAt'));
        $this->assertEquals($testObj->getAttribute('created_at'), $testObj->getAttribute('createdAt'));

        $this->assertEquals($data['updated_at'], $testObj->getAttribute('updated_at'));
        $this->assertEquals($data['updated_at'], $testObj->getAttribute('updatedAt'));
        $this->assertEquals($testObj->getAttribute('updated_at'), $testObj->getAttribute('updatedAt'));
    }

    /**
     * Test.
     */
    public function testMethodSetAttribute(): void
    {
        $testObj = new HasSnakeCaseAttributesTraitMock();
        $testObj->setDateFormat('Y-m-d H:i:s');
        $data = [
            'id' => rand(100, 999),
            'first_name' => 'FName' . rand(100, 999),
            'last_name' => 'LName' . rand(100, 999),
            'email' => 'name' . rand(100, 999) . '@example.com',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        foreach ($data as $key => $value) {
            $snakeCaseKey = Str::snake($key);
            $testObj->setAttribute($snakeCaseKey, $value);
            $this->assertEquals($value, $testObj->getAttribute($key));
            $this->assertEquals($value, $testObj->getAttribute($snakeCaseKey));
            $this->assertEquals($testObj->getAttribute($key), $testObj->getAttribute($snakeCaseKey));
        }
    }

    /**
     * Regression test: Laravel 13 changed Model::setAttribute() to forward the
     * mutator's return value through setMutatedAttributeValue(). A void mutator
     * (implicit null return) broke the strict `: self` return-type contract in
     * HasSnakeCaseAttributes::setAttribute().
     *
     * This test ensures setAttribute() always returns the model instance, even
     * when a set<Xxx>Attribute() mutator is defined and returns null/void.
     */
    public function testSetAttributeReturnsSelfWhenMutatorIsVoid(): void
    {
        $testObj = new HasSnakeCaseAttributesTraitMock();

        // snake_case path (attribute already exists in $attributes after first touch)
        $result = $testObj->setAttribute('display_name', 'john doe');
        $this->assertSame($testObj, $result, 'setAttribute() must return $this even with a void mutator (snake_case key).');
        $this->assertEquals('JOHN DOE', $testObj->getAttribute('display_name'));

        // camelCase path (trait must snake_case-resolve the key and still return $this)
        $result = $testObj->setAttribute('displayName', 'jane doe');
        $this->assertSame($testObj, $result, 'setAttribute() must return $this even with a void mutator (camelCase key).');
        $this->assertEquals('JANE DOE', $testObj->getAttribute('display_name'));
        $this->assertEquals('JANE DOE', $testObj->getAttribute('displayName'));
    }

    /**
     * Regression test: direct property assignment ($model->xxx = 'value') must not
     * throw TypeError when the target attribute has a void mutator. This mirrors
     * real-world Eloquent usage via Model::__set().
     */
    public function testMagicSetterDoesNotThrowWithVoidMutator(): void
    {
        $testObj = new HasSnakeCaseAttributesTraitMock();

        $testObj->display_name = 'alice';
        $this->assertEquals('ALICE', $testObj->getAttribute('display_name'));

        $testObj->displayName = 'bob';
        $this->assertEquals('BOB', $testObj->getAttribute('display_name'));
        $this->assertEquals('BOB', $testObj->getAttribute('displayName'));
    }
}
