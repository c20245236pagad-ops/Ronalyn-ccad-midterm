<?php

namespace App\Services;

use App\Models\Certification;

class TradeCertificationService
{
    public function __construct(
        private readonly CertificationService $certificationService,
    ) {}

    public function createCertification(array $data): Certification
    {
        return $this->certificationService->createCertification($data);
    }

    public function updateCertification(
        Certification $certification,
        array $data,
    ): Certification {
        return $this->certificationService->updateCertification($certification, $data);
    }
}
