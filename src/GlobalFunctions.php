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
    function option(ConfigOption $option): mixed
    {
        return service(OptionController::class)->getValue($option);
    }
}
