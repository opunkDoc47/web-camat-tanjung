<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\AjuanMasyarakat;
use App\Models\FormLayanan;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AjuanMasyarakat>
 */
class AjuanMasyarakatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Str::uuid()->toString(),
            'form_layanan_id' => FormLayanan::factory(),
            'code' => 'AJUAN-' . strtoupper(Str::random(8)),
            'hasil_form_inputan' => $this->generateFormInputData(),
            'status' => $this->faker->randomElement(['baru', 'proses', 'tolak', 'setujui']),
            'alasan' => $this->faker->optional()->sentence(),
        ];
    }
    
    /**
     * Generate form input data based on the form layanan structure
     */
    private function generateFormInputData()
    {
        // Generate sample data with WhatsApp field
        $data = [
            'whatsapp' => $this->faker->numerify('628##########'), // Indonesian WhatsApp format
            'nama_lengkap' => $this->faker->name,
            'email' => $this->faker->email,
            'alamat' => $this->faker->address,
        ];
        
        return json_encode($data);
    }
}