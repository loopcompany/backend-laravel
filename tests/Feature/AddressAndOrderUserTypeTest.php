<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Province;
use App\Models\Region;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AddressAndOrderUserTypeTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $accountType = 'individual'): User
    {
        return User::create([
            'name' => 'Test',
            'last_name' => 'User',
            'phone' => '0912' . str_pad((string) random_int(1000000, 9999999), 7, '0', STR_PAD_LEFT),
            'password' => Hash::make('password123'),
            'account_type' => $accountType,
            'phone_verified_at' => now(),
        ]);
    }

    public function test_user_type_helpers_handle_individual_typo_null_and_company_org_types(): void
    {
        $individual = new User(['account_type' => 'individual']);
        $typoIndividual = new User(['account_type' => 'indiviual']);
        $nullType = new User(['account_type' => null]);
        $company = new User(['account_type' => 'company']);
        $govOrg = new User(['account_type' => 'g_organization']);
        $semiGovOrg = new User(['account_type' => 's_g_organization']);

        $this->assertTrue($individual->isIndividual());
        $this->assertFalse($individual->isOrganization());

        $this->assertTrue($typoIndividual->isIndividual());
        $this->assertFalse($typoIndividual->isOrganization());

        $this->assertTrue($nullType->isIndividual());
        $this->assertFalse($nullType->isOrganization());

        $this->assertFalse($company->isIndividual());
        $this->assertTrue($company->isOrganization());
        $this->assertTrue($company->isCompany());

        $this->assertFalse($govOrg->isIndividual());
        $this->assertTrue($govOrg->isOrganization());

        $this->assertFalse($semiGovOrg->isIndividual());
        $this->assertTrue($semiGovOrg->isOrganization());
    }

    public function test_create_address_accepts_persian_digits_and_rejects_unknown_region_gracefully(): void
    {
        $user = $this->makeUser('individual');
        $province = Province::create(['title' => 'تهران']);
        $city = City::create(['province_id' => $province->id, 'title' => 'تهران']);
        $region = Region::create(['city_id' => $city->id, 'title' => 'منطقه ۱', 'code' => '1']);

        $payload = [
            'title' => 'منزل',
            'fname' => 'علی',
            'lname' => 'رضایی',
            'mobile' => '۰۹۱۲۳۴۵۶۷۸۹',
            'city' => 'تهران',
            'region' => '۱',
            'unit' => '۲',
            'number' => '۱۰',
            'floor' => '۳',
            'address' => 'تهران خیابان ولیعصر بالاتر از پارک ساعی کوچه اول پلاک ۱۰',
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/addresses', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.region', '1')
            ->assertJsonPath('data.unit', '2');

        $this->assertDatabaseHas('user_addresses', [
            'user_id' => $user->id,
            'region_id' => $region->id,
            'unit' => '2',
            'number' => '10',
            'floor' => '3',
        ]);

        // Missing region in DB should return 422 instead of 500 null dereference
        Region::where('code', '22')->delete();
        $badPayload = array_merge($payload, ['region' => '22']);
        $badResponse = $this->actingAs($user, 'sanctum')
            ->postJson('/api/addresses', $badPayload);

        $badResponse->assertStatus(422)
            ->assertJsonValidationErrors(['region']);

        $otherCity = City::create(['province_id' => $province->id, 'title' => 'ری']);
        $otherRegion = Region::create(['city_id' => $otherCity->id, 'title' => 'منطقه ری', 'code' => '1']);
        $this->postJson('/api/addresses', $payload + ['region_id' => $otherRegion->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['region']);
    }

    public function test_update_address_persists_building_fields_and_updates_region_id(): void
    {
        $user = $this->makeUser('individual');
        $province = Province::create(['title' => 'تهران']);
        $city = City::create(['province_id' => $province->id, 'title' => 'تهران']);
        $region1 = Region::create(['city_id' => $city->id, 'title' => 'منطقه ۱', 'code' => '1']);
        $region2 = Region::create(['city_id' => $city->id, 'title' => 'منطقه ۲', 'code' => '2']);

        $address = UserAddress::create([
            'user_id' => $user->id,
            'title' => 'منزل',
            'fname' => 'علی',
            'lname' => 'رضایی',
            'mobile' => '09123456789',
            'city' => 'تهران',
            'region' => '1',
            'region_id' => $region1->id,
            'unit' => '1',
            'number' => '5',
            'floor' => '1',
            'address' => 'تهران خیابان ولیعصر بالاتر از پارک ساعی کوچه اول پلاک ۵',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->putJson("/api/addresses/{$address->id}", [
                'region' => '۲',
                'unit' => '۴',
                'number' => '۱۲',
                'floor' => '۲',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->putJson("/api/addresses/{$address->id}", ['city' => 'ری'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['region']);

        $this->assertDatabaseHas('user_addresses', [
            'id' => $address->id,
            'city' => 'تهران',
            'region' => '2',
            'region_id' => $region2->id,
            'unit' => '4',
            'number' => '12',
            'floor' => '2',
        ]);
    }
}
