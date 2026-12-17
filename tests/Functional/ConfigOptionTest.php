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

use Medas\ConfigOptions\OptionController;
use Medas\ConfigOptionsTest\MockUps\MockConfigOption;
use Medas\Core\Interfaces\ConfigManager;
use PHPUnit\Framework\TestCase;

class ConfigOptionTest extends TestCase
{
    public function testOptionPath(): void
    {
        $option = service(MockConfigOption::class);
        $controller = service(OptionController::class);
        $manager = service(ConfigManager::class);
        $value = $manager->getValue($controller->getPath($option));

        self::assertEquals('service-manager', $value);
    }

    public function testOptionValidator(): void
    {
        $option = service(MockConfigOption::class);

        self::assertNotTrue($option->isValid(false));
        self::assertTrue($option->isValid('string'));
    }
}
