<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

use Medas\ConfigOptions\OptionController;
use Medas\Core\Interfaces\ConfigOption;

// This file should be in the global namespace
if (!function_exists('option')) {
    /**
     * Returns the value of a config option. Where possible, inject it with the `ConfigValue` attribute instead.
     *
     * @throws \Medas\ConfigOptions\Exceptions\NoConfigValueFound When there's no configured value and no default.
     * @throws \Medas\ConfigOptions\Exceptions\ValueDoesNotPassValidator When the option refuses the configured value.
     */
    function option(ConfigOption $option): mixed
    {
        return service(OptionController::class)->getValue($option);
    }
}
