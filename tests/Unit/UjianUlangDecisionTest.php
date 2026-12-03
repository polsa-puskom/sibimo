<?php

namespace Tests\Unit;

use App\Http\Controllers\Dospem\PenilaianSidangController;
use App\Models\PenilaianSidang;
use Illuminate\Support\Collection;
use Tests\TestCase;

class UjianUlangDecisionTest extends TestCase
{
    public function test_unanimous_retry_recommendation_requires_a_retry_even_if_score_passes(): void
    {
        $outcome = $this->resolveOutcome([
            'pembimbing' => true,
            'ketua' => true,
            'penguji' => true,
        ], 'lulus');

        $this->assertSame('ujian ulang', $outcome);
    }

    public function test_unanimous_pass_recommendation_keeps_the_score_scale_result(): void
    {
        $outcome = $this->resolveOutcome([
            'pembimbing' => false,
            'ketua' => false,
            'penguji' => false,
        ], 'ujian ulang');

        $this->assertSame('ujian ulang', $outcome);
        $this->assertSame('lulus', $this->resolveOutcome([
            'pembimbing' => false,
            'ketua' => false,
            'penguji' => false,
        ], 'lulus'));
    }

    public function test_chair_decides_when_recommendations_disagree(): void
    {
        $recommendations = [
            'pembimbing' => true,
            'ketua' => false,
            'penguji' => false,
        ];

        $this->assertNull($this->resolveOutcome($recommendations, 'lulus'));
        $this->assertSame('lulus', $this->resolveOutcome($recommendations, 'ujian ulang', false));
        $this->assertSame('ujian ulang', $this->resolveOutcome($recommendations, 'lulus', true));
    }

    private function resolveOutcome(array $recommendations, string $scoreOutcome, ?bool $chairDecision = null): ?string
    {
        $penilaianList = new Collection();
        foreach ($recommendations as $peran => $rekomendasi) {
            $penilaian = new PenilaianSidang([
                'peran' => $peran,
                'rekomendasi_ujian_ulang' => $rekomendasi,
                'keputusan_ujian_ulang' => $peran === 'ketua' ? $chairDecision : null,
            ]);
            $penilaianList->push($penilaian);
        }

        $controller = new PenilaianSidangController();
        $method = new \ReflectionMethod($controller, 'finalExamOutcome');
        $method->setAccessible(true);

        return $method->invoke($controller, $penilaianList, ['keterangan' => $scoreOutcome], true);
    }
}
