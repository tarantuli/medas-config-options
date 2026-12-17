<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConfigOptionsTest\MockUps;

use Medas\Core\Attributes\{ConfigValue, Service};

#[Service]
readonly class MockServiceWithConfigInjection
{
    public function __construct(
        #[ConfigValue(MockConfigOption::class)]
        private string $project,
    )
    {
    }

    public function getProject(): string
    {
        return $this->project;
    }
}
