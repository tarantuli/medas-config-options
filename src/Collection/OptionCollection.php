<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConfigOptions\Collection;

use Medas\Core\Interfaces\{ConfigGroup, ConfigOption};

/**
 * All config groups and options of the application, arranged so that you can go through them from the top down.
 *
 * @see Collector
 */
class OptionCollection
{
    /** The key in `$groups` of the groups that have no parent. */
    public const string ROOT_GROUP_KEY = '__root__';

    public function __construct(
        /** @var ConfigGroup[][] The groups by the class of their parent */
        public array $groups = [],

        /** @var ConfigOption[][] The options by the class of their group */
        public array $options = [],
    )
    {
    }

    /**
     * Returns the groups at the top, to start from.
     *
     * @return ConfigGroup[]
     */
    public function rootGroups(): array
    {
        return $this->groups[self::ROOT_GROUP_KEY] ?? [];
    }
}
