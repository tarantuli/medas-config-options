<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConfigOptions;

use Medas\Core\Interfaces\DependsOnSourceFiles;

/**
 * The compiled form of a parameter tagged with @class(Medas\Core\Attributes\ConfigValue): the config option class,
 * plus the declared types, which the string value from the configuration is converted to.
 *
 * The option's path and default are taken over from the option when the plan is compiled, so the value can be read
 * without creating the option and its groups on every request. Only where the option has a say is it still asked at
 * run time: for a configured value when it validates or unserializes values, and for its default when that can't be
 * stored in the plan. A default is never validated, so an option that validates is not needed when nothing is
 * configured.
 */
readonly class CompiledConfigValue implements DependsOnSourceFiles
{
    /**
     * @param list<array{string, bool}> $types Type name and whether the type allows null
     * @param string[] $sourceFiles The option's and its groups' files, so a changed name or default is picked up
     */
    public function __construct(
        public string $configOption,
        public array  $types,
        public bool   $configuredValueThroughOption,
        public bool   $defaultThroughOption,
        public string $path,
        public bool   $hasDefault,
        public mixed  $default,
        private array $sourceFiles,
    )
    {
    }

    public function sourceFiles(): array
    {
        return $this->sourceFiles;
    }
}
