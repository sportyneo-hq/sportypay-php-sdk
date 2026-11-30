<?php

namespace Sportyneo\SDK\Resources;

use Sportyneo\SDK\Client\Client;

/**
 * Base Resource class
 */
abstract class BaseResource
{
    /** @var Client */
    protected $client;

    /** @var string */
    protected $endpoint;

    /**
     * BaseResource constructor.
     */
    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * List all resources with pagination
     */
    public function all(array $params = []): array
    {
        return $this->client->get($this->endpoint, $params);
    }

    /**
     * Get a specific resource by ID
     */
    public function get(int $id): array
    {
        return $this->client->get($this->endpoint.'/'.$id);
    }

    /**
     * Create a new resource
     */
    public function create(array $data): array
    {
        return $this->client->post($this->endpoint, $data);
    }

    /**
     * Update an existing resource
     */
    public function update(int $id, array $data): array
    {
        return $this->client->put($this->endpoint.'/'.$id, $data);
    }

    /**
     * Delete a resource
     */
    public function delete(int $id): array
    {
        return $this->client->delete($this->endpoint.'/'.$id);
    }
}
