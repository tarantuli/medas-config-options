<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConfigOptionsTest\Functional;

use Medas\ConfigOptions\Collection\{Collector, OptionCollection};
use Medas\ConfigOptionsTest\MockUps\MockConfigGroup;
use PHPUnit\Framework\TestCase;

class CollectorTest extends TestCase
{
    public function testCollector(): void
    {
        $result = service(Collector::class)->collect();

        self::assertArrayHasKey(OptionCollection::ROOT_GROUP_KEY, $result->groups);
        self::assertArrayHasKey(MockConfigGroup::class, $result->groups);
    }
}
