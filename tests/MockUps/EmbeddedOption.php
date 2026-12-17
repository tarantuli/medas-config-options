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

use Medas\Core\{Attributes\Service, Interfaces\ConfigGroup, Interfaces\ConfigOption};

#[Service]
readonly class EmbeddedOption implements ConfigOption
{
    public function __construct(
        private readonly EmbeddedGroup $group,
    )
    {
    }

    public function group(): ConfigGroup
    {
        return $this->group;
    }

    public function name(): string
    {
        return 'embedded-option';
    }

    public function description(): string
    {
        return 'An embedded option';
    }

    public function hasDefault(): bool
    {
        return true;
    }

    public function default(): array
    {
        return ['á', 'í'];
    }
}
