<?php

namespace Upcloud\Types;

use Upcloud\Core\Json\JsonSerializableType;
use Upcloud\Core\Json\JsonProperty;

/**
 * System-wide settings for the pg_cron extension
 */
class DatabaseServicePropertiesPgPgCron extends JsonSerializableType
{
    /**
     * @var ?int $maxRunningJobs Maximum number of pg_cron jobs that can run concurrently. Only applied to services with the granite service architecture; legacy services accept the value but do not apply it. When omitted, PostgreSQL applies the pg_cron default for the active scheduler mode. Must not exceed max_worker_processes minus one. Changing this parameter causes a service restart.
     */
    #[JsonProperty('max_running_jobs')]
    public ?int $maxRunningJobs;

    /**
     * @param array{
     *   maxRunningJobs?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->maxRunningJobs = $values['maxRunningJobs'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
