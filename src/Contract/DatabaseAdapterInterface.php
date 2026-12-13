<?php

declare(strict_types=1);

namespace Ksfraser\ProjectManagement\Contract;

use ksfraser\CommonDb\Contract\DbConnectionInterface;

/**
 * Transport adapter contract for this package.
 *
 * Implementations translate the package's `DbConnectionInterface` calls into
 * a concrete transport: `FaDbAdapter` (native `db_*` calls) inside FrontAccounting,
 * `PdoDbAdapter` in tests/CLI. The package itself never names or constructs a
 * transport — the consumer injects one.
 *
 * @package Ksfraser\ProjectManagement\Contract
 * @since   1.0.0
 */
interface DatabaseAdapterInterface extends DbConnectionInterface
{
}
