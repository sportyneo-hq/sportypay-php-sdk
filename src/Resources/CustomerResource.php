<?php

namespace Sportypay\SDK\Resources;

/**
 * Customer Resource
 */
class CustomerResource extends BaseResource
{
    protected $endpoint = '/customers';

    /**
     * Find customer by email
     */
    public function findByEmail(string $email): ?array
    {
        $result = $this->client->get($this->endpoint, ['email' => $email]);

        return $result['data'][0] ?? null;
    }

    /**
     * Find customer by external ID
     */
    public function findByExternalId(int $externalId): ?array
    {
        $result = $this->client->get($this->endpoint, ['external_id' => $externalId]);

        return $result['data'][0] ?? null;
    }
}
