<?php

declare(strict_types=1);

namespace HiTechCloud\BillManager\Dedicated\Tests;

use HiTechCloud\BillManager\Testing\ServiceModuleTestCase;

final class ModuleTest extends ServiceModuleTestCase
{
    protected function group(): string
    {
        return 'dedicated';
    }

    protected function entry(): string
    {
        return dirname(__DIR__) . '/processing/pmhitechclouddedicated';
    }
}
