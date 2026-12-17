<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConfigOptions\ConsoleCommands;

use Medas\ConfigOptions\{
    Collection\Collector,
    Collection\OptionCollection,
    Exceptions\NoConfigValueFound,
    OptionController
};
use Medas\Console\{
    Commands\Argument,
    Commands\BaseConsoleCommand,
    Commands\CommandInput,
    Commands\ConsoleCommandGroup,
    Commands\Option,
    Formats\SafeColor,
    Printer,
    Text
};
use Medas\Core\{
    Attributes\Service,
    Interfaces\ConfigGroup,
    Interfaces\ConfigOption,
    Interfaces\IsSensitive,
    StringMaker,
    StringMaker\Settings
};

/**
 * Console command `config-options:list` (alias `options`): prints every config option with its description, default and
 * current value, arranged as in a `.yaml` file. With arguments, only the options that have all those texts in their
 * name or description.
 *
 * The value of a sensitive option isn't shown, unless the command is run with `--show-sensitive`. Its default is always
 * shown.
 *
 * @assumes Every configured value is valid. The list stops at the first one that its option refuses.
 * @see \Medas\Core\Interfaces\IsSensitive
 */
#[Service]
readonly class ListOptions extends BaseConsoleCommand
{
    private Settings $stringMakerSettings;

    public function __construct(
        /** Finds the options. */
        private Collector        $collector,

        /** The `config-options` group this command is listed under. */
        private Group            $group,

        /** Has the current values. */
        private OptionController $optionController,

        /** Prints the list. */
        private Printer          $printer,
    )
    {
        $this->stringMakerSettings = new Settings(
            quotesOnlyAroundWhitespace: true,
            forceUtf8: true,
            alwaysAddClass: true,
            useObjectIds: false,
        );
    }

    public function group(): ConsoleCommandGroup
    {
        return $this->group;
    }

    public function name(): string
    {
        return 'list';
    }

    public function description(): string
    {
        return 'Lists all options and default values';
    }

    public function arguments(): array
    {
        return [
            Argument::variadic('filter', description: 'Filter options by name or description'),
        ];
    }

    public function options(): array
    {
        return [
            Option::noValue('show-sensitive', 's', description: 'Show sensitive options'),
        ];
    }

    public function process(CommandInput $input): void
    {
        $collection = $this->collector->collect();
        $filters = [];

        if ($input->hasArgument('filter')) {
            foreach ($input->getArgument('filter') as $filter) {
                $filters[] = strtolower($filter);
            }
        }

        foreach ($collection->rootGroups() as $group) {
            $this->processGroup(0, $group, $collection, $input, $filters);
        }
    }

    private function processGroup(
        int              $depth,
        ConfigGroup      $group,
        OptionCollection $collection,
        CommandInput     $input,
        array            $filters,
        array            $unprintedNames = []
    ): void
    {
        if ($input->hasArgument('filter')) {
            $unprintedNames[$depth] = $group->name();
        }
        else {
            $this->printer
                ->printLine(Text::create(str_repeat('  ', $depth) . $group->name() . ':', SafeColor::LightYellow));
        }

        $showSensitive = $input->hasOption('show-sensitive');

        foreach ($collection->options[$group::class] ?? [] as $option) {
            if ($input->hasArgument('filter') && !$this->matchesFilter($option, $filters)) {
                continue;
            }

            if ($unprintedNames) {
                foreach ($unprintedNames as $unprintedDepth => $name) {
                    $this->printer
                        ->printLine(Text::create(str_repeat('  ', $unprintedDepth) . $name . ':', SafeColor::LightYellow));
                }

                $unprintedNames = [];
            }

            $this->handleDescriptionAndDefault($depth, $option);
            $this->handleNameAndValue($depth, $option, $showSensitive);
            $this->printer->printEol();
        }

        foreach ($collection->groups[$group::class] ?? [] as $childGroup) {
            $this->processGroup(
                $depth + 1,
                $childGroup,
                $collection,
                $input,
                $filters,
                $unprintedNames
            );
        }
    }

    private function matchesFilter(ConfigOption $option, array $filters): bool
    {
        $text = strtolower($option->name() . ' ' . $option->description());

        return array_all($filters, fn($filter) => str_contains($text, $filter));
    }

    private function handleDescriptionAndDefault(int $depth, ConfigOption $option): void
    {
        $texts = [];
        $description = $this->compileDescription($option, $depth);
        $texts[] = Text::create($description, SafeColor::Red);

        if ($option->hasDefault()) {
            $defaultAsString = StringMaker::instance()->fromVariable(
                $option->default(),
                $this->stringMakerSettings
            );

            $texts[] = Text::create(', default: ', SafeColor::Red);
            $texts[] = Text::create($defaultAsString, SafeColor::Yellow);
        }

        $this->printer->printLine(...$texts);
    }

    private function compileDescription(ConfigOption $option, int $depth): string
    {
        $paragraphs = explode("\n", $option->description());
        $description = '';

        foreach ($paragraphs as $paragraph) {
            $indent = str_repeat('  ', $depth + 1) . '# ';
            $availableWidth = 78 - mb_strlen($indent);
            $words = preg_split('/\s+/', trim($paragraph), flags: PREG_SPLIT_NO_EMPTY);
            $lines = [];
            $currentLine = '';

            foreach ($words as $word) {
                if ($currentLine === '') {
                    $currentLine = $word;
                }
                elseif (mb_strlen($currentLine) + 1 + mb_strlen($word) <= $availableWidth) {
                    $currentLine .= ' ' . $word;
                }
                else {
                    $lines[] = $currentLine;
                    $currentLine = $word;
                }
            }

            if ($currentLine !== '') {
                $lines[] = $currentLine;
            }

            foreach ($lines as $line) {
                $description .= $indent . $line . "\n";
            }
        }

        return rtrim($description);
    }

    private function handleNameAndValue(int $depth, ConfigOption $option, bool $showSensitive): void
    {
        $texts = [];

        $texts[] = Text::create(
            str_repeat('  ', $depth + 1) . $option->name() . ': ',
            SafeColor::LightGray
        );

        if (!$showSensitive && $option instanceof IsSensitive) {
            $texts[] = Text::create('[REDACTED]', SafeColor::Gray);
        }
        else {
            try {
                $value = $this->optionController->getValue($option);

                $valueAsString = StringMaker::instance()->fromVariable(
                    $value,
                    $this->stringMakerSettings
                );

                $texts[] = Text::create($valueAsString, SafeColor::Green);
            }
            catch (NoConfigValueFound) {
                $texts[] = Text::create('[NO VALUE]', SafeColor::LightBlue);
            }
        }

        $this->printer->printLine(...$texts);
    }

    public function aliases(): array
    {
        return ['options'];
    }
}
