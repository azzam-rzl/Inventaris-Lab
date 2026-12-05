<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\PenanggungJawab;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_can_manage_all_four_inventory_records(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('kategori.create'))->assertOk();
        $this->post(route('kategori.store'), ['nama' => 'Perangkat Presentasi'])
            ->assertRedirect(route('kategori.index'));
        $kategori = Kategori::sole();

        $this->get(route('penanggung-jawab.create'))->assertOk();
        $this->post(route('penanggung-jawab.store'), ['nama' => 'Rani Pratama'])
            ->assertRedirect(route('penanggung-jawab.index'));
        $penanggungJawab = PenanggungJawab::sole();

        $ruanganData = [
            'kode' => 'LAB-1',
            'nama' => 'Laboratorium 1',
            'penanggung_jawab_id' => $penanggungJawab->id,
        ];
        $this->get(route('ruangan.create'))->assertOk();
        $this->post(route('ruangan.store'), $ruanganData)->assertRedirect(route('ruangan.index'));
        $ruangan = Ruangan::sole();

        $barangData = [
            'kode' => 'PRJ-001',
            'nama' => 'Proyektor Ruang Lab',
            'kategori_id' => $kategori->id,
            'ruangan_id' => $ruangan->id,
            'kondisi' => 'baik',
        ];
        $this->get(route('barang.create'))->assertOk();
        $this->post(route('barang.store'), $barangData)->assertRedirect(route('barang.index'));
        $barang = Barang::sole();
        $this->assertDatabaseHas('barang', $barangData);

        $this->get(route('kategori.index'))->assertOk()->assertSee('Perangkat Presentasi');
        $this->get(route('penanggung-jawab.index'))->assertOk()->assertSee('Rani Pratama');
        $this->get(route('ruangan.index'))->assertOk()->assertSee('Laboratorium 1');
        $this->get(route('barang.index'))->assertOk()->assertSee('PRJ-001');

        $this->get(route('kategori.edit', $kategori))->assertOk();
        $this->put(route('kategori.update', $kategori), ['nama' => 'Perangkat Multimedia'])
            ->assertRedirect(route('kategori.index'));
        $this->assertDatabaseHas('kategori', ['id' => $kategori->id, 'nama' => 'Perangkat Multimedia']);

        $this->get(route('penanggung-jawab.edit', $penanggungJawab))->assertOk();
        $this->put(route('penanggung-jawab.update', $penanggungJawab), [
            'nama' => 'Rani Pratama',
            'kontak' => '081234567890',
        ])->assertRedirect(route('penanggung-jawab.index'));
        $this->assertDatabaseHas('penanggung_jawab', ['id' => $penanggungJawab->id, 'kontak' => '081234567890']);

        $this->get(route('ruangan.edit', $ruangan))->assertOk();
        $this->put(route('ruangan.update', $ruangan), array_replace($ruanganData, ['nama' => 'Lab Komputer 1']))
            ->assertRedirect(route('ruangan.index'));
        $this->assertDatabaseHas('ruangan', ['id' => $ruangan->id, 'nama' => 'Lab Komputer 1']);

        $this->get(route('barang.edit', $barang))->assertOk();
        $this->put(route('barang.update', $barang), array_replace($barangData, ['kondisi' => 'rusak']))
            ->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barang', ['id' => $barang->id, 'kondisi' => 'rusak']);
        $this->get(route('barang.index'))->assertOk()->assertSee('Rusak')->assertSee('Rani Pratama');

        $this->delete(route('barang.destroy', $barang))->assertRedirect(route('barang.index'));
        $this->delete(route('ruangan.destroy', $ruangan))->assertRedirect(route('ruangan.index'));
        $this->delete(route('kategori.destroy', $kategori))->assertRedirect(route('kategori.index'));
        $this->delete(route('penanggung-jawab.destroy', $penanggungJawab))
            ->assertRedirect(route('penanggung-jawab.index'));

        $this->assertModelMissing($barang);
        $this->assertModelMissing($ruangan);
        $this->assertModelMissing($kategori);
        $this->assertModelMissing($penanggungJawab);
    }

    public function test_room_can_be_created_and_shown_without_a_person_in_charge(): void
    {
        $this->actingAs(User::factory()->create());
        $roomData = ['kode' => 'LAB-2', 'nama' => 'Laboratorium 2'];

        $this->get(route('ruangan.create'))->assertOk()->assertSee('(opsional)');
        $this->post(route('ruangan.store'), $roomData)
            ->assertRedirect(route('ruangan.index'));
        $ruangan = Ruangan::sole();
        $this->assertNull($ruangan->penanggung_jawab_id);

        $penanggungJawab = PenanggungJawab::create(['nama' => 'Rani Pratama']);
        $this->put(route('ruangan.update', $ruangan), $roomData + ['penanggung_jawab_id' => $penanggungJawab->id])
            ->assertRedirect(route('ruangan.index'));
        $this->assertEquals($penanggungJawab->id, $ruangan->refresh()->penanggung_jawab_id);
        $this->put(route('ruangan.update', $ruangan), $roomData + ['penanggung_jawab_id' => ''])
            ->assertRedirect(route('ruangan.index'));
        $this->assertNull($ruangan->refresh()->penanggung_jawab_id);

        $kategori = Kategori::create(['nama' => 'Perangkat Presentasi']);
        Barang::create([
            'kode' => 'PRJ-001',
            'nama' => 'Proyektor',
            'kategori_id' => $kategori->id,
            'ruangan_id' => $ruangan->id,
            'kondisi' => 'baik',
        ]);

        $this->get(route('ruangan.index'))->assertOk()->assertSee('Belum ditentukan');
        $this->get(route('barang.index'))->assertOk()->assertSee('Belum ditentukan');
    }

    public function test_inventory_codes_and_relationship_fields_are_validated(): void
    {
        $this->actingAs(User::factory()->create());
        [$barang, $kategori, $ruangan] = $this->createLinkedInventory();

        $this->from(route('barang.create'))->post(route('barang.store'), [
            'kode' => strtolower($barang->kode),
            'nama' => 'Proyektor cadangan',
            'kategori_id' => $kategori->id,
            'ruangan_id' => $ruangan->id,
            'kondisi' => 'baik',
        ])->assertRedirect(route('barang.create'))->assertSessionHasErrors('kode');

        $this->from(route('barang.create'))->post(route('barang.store'), [
            'kode' => 'PRJ-002',
            'nama' => 'Proyektor cadangan',
            'kategori_id' => $kategori->id + 1,
            'ruangan_id' => $ruangan->id + 1,
            'kondisi' => 'lainnya',
        ])->assertRedirect(route('barang.create'))->assertSessionHasErrors(['kategori_id', 'ruangan_id', 'kondisi']);

        $this->assertDatabaseCount('barang', 1);
    }

    public function test_linked_inventory_records_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        [$barang, $kategori, $ruangan, $penanggungJawab] = $this->createLinkedInventory();

        $this->delete(route('kategori.destroy', $kategori))
            ->assertRedirect(route('kategori.index'))->assertSessionHas('error');
        $this->delete(route('ruangan.destroy', $ruangan))
            ->assertRedirect(route('ruangan.index'))->assertSessionHas('error');
        $this->delete(route('penanggung-jawab.destroy', $penanggungJawab))
            ->assertRedirect(route('penanggung-jawab.index'))->assertSessionHas('error');

        $this->assertModelExists($barang);
        $this->assertModelExists($kategori);
        $this->assertModelExists($ruangan);
        $this->assertModelExists($penanggungJawab);
    }

    private function createLinkedInventory(): array
    {
        $kategori = Kategori::create(['nama' => 'Perangkat Presentasi']);
        $penanggungJawab = PenanggungJawab::create(['nama' => 'Rani Pratama']);
        $ruangan = Ruangan::create([
            'kode' => 'LAB-1',
            'nama' => 'Laboratorium 1',
            'penanggung_jawab_id' => $penanggungJawab->id,
        ]);
        $barang = Barang::create([
            'kode' => 'PRJ-001',
            'nama' => 'Proyektor Ruang Lab',
            'kategori_id' => $kategori->id,
            'ruangan_id' => $ruangan->id,
            'kondisi' => 'baik',
        ]);

        return [$barang, $kategori, $ruangan, $penanggungJawab];
    }
}
