<?php

declare(strict_types=1);

namespace Rasuvaeff\DocExec\Tests\Statement;

use Rasuvaeff\DocExec\Statement\StatementParseError;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Test;

#[Test]
#[Covers(StatementParseError::class)]
final class StatementParseErrorTest
{
    public function carriesTheParserMessageAndTheBlockLine(): void
    {
        $error = new StatementParseError('unexpected token ";"', 3);

        Assert::same($error->getMessage(), 'unexpected token ";"');
        Assert::same($error->blockLine, 3);
    }
}
