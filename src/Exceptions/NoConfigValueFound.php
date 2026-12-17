<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConfigOptions\Exceptions;

use Medas\Core\{Exceptions\BaseException, Interfaces\ConfigOption};

class NoConfigValueFound extends BaseException
{
    public function __construct(ConfigOption $configOption)
    {
        parent::__construct($configOption::class);
    }

    public function pattern(): string
    {
        return 'No config value found for %s';
    }
}
