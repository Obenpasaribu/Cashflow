<?php

namespace Tests\Unit;

use App\Models\Transaction;
use PHPUnit\Framework\TestCase;

class TransactionModelTest extends TestCase
{
    public function test_description_is_mapped_to_notes()
    {
        $t = new Transaction([
            'notes' => 'Sample notes',
        ]);

        $this->assertEquals('Sample notes', $t->description);
    }

    public function test_is_finished_maps_to_is_settled()
    {
        $t = new Transaction([
            'is_settled' => 1,
        ]);

        $this->assertTrue($t->is_finished);

        $t2 = new Transaction([
            'is_settled' => 0,
        ]);

        $this->assertFalse($t2->is_finished);
    }

    public function test_cover_maps_to_receipt()
    {
        $t = new Transaction([
            'receipt' => 'receipts/file.png',
        ]);

        $this->assertEquals('receipts/file.png', $t->cover);
    }
}
