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

use Medas\Core\{
    Attributes\Service,
    Interfaces\ConfigManager,
    Interfaces\ConfigOption,
    Interfaces\ConfigOptionController,
    Interfaces\Serializer,
    Interfaces\Validator
};

#[Service]
readonly class OptionController implements ConfigOptionController
{
    private \SplObjectStorage $values;

    public function __construct(
        private ConfigManager $configManager,
    )
    {
        $this->values = new \SplObjectStorage();
    }

    public function getValue(ConfigOption $option): mixed
    {
        if ($this->values->offsetExists($option)) {
            return $this->values[$option];
        }

        $path = $this->getPath($option);

        if ($this->configManager->hasValue($path)) {
            $value = $this->configManager->getValue($path);

            if ($option instanceof Validator && !$option->isValid($value)) {
                /** @noinspection PhpParamsInspection $option is most certainly also a ConfigOption */
                throw new Exceptions\ValueDoesNotPassValidator($value, $option);
            }

            if ($option instanceof Serializer) {
                $value = $option->unserialize($value);
            }

            $this->values->offsetSet($option, $value);

            return $value;
        }
        elseif ($option->hasDefault()) {
            $default = $option->default();

            $this->values->offsetSet($option, $default);

            return $default;
        }

        throw new Exceptions\NoConfigValueFound($option);
    }

    public function getPath(ConfigOption $option): string
    {
        $path = $option->name();
        $group = $option->group();

        do {
            $path = $group->name() . '.' . $path;
        } while ($group = $group->parent());

        return $path;
    }

    public function hasValue(ConfigOption $option): bool
    {
        return $option->hasDefault() || $this->configManager->hasValue($this->getPath($option));
    }
}
