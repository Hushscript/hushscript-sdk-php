<?php

declare(strict_types=1);

use SebastianBergmann\CodeCoverage\Report\Facade;
use SebastianBergmann\CodeCoverage\Serialization\Unserializer;

require dirname(__DIR__).'/vendor/autoload.php';

$path = $argv[1] ?? '';
$lineFloor = (float) ($argv[2] ?? '90');
$branchFloor = (float) ($argv[3] ?? '85');
if ($path === '' || ! is_file($path) || ! is_readable($path)) {
    fwrite(STDERR, "cannot read the PHP coverage report at {$path}\n");
    exit(1);
}
try {
    $summary = Facade::fromSerializedData((new Unserializer())->unserialize($path))->summary();
} catch (Throwable $error) {
    fwrite(STDERR, "cannot read the PHP coverage report at {$path}: {$error->getMessage()}\n");
    exit(1);
}
if (! $summary->hasBranchAndPathCoverage()) {
    fwrite(STDERR, "the coverage report has no branch coverage data\n");
    exit(1);
}
$passed = true;
foreach ([
    'line' => [$summary->numberOfExecutedLines(), $summary->numberOfExecutableLines(), $lineFloor],
    'branch' => [$summary->numberOfExecutedBranches(), $summary->numberOfExecutableBranches(), $branchFloor],
] as $kind => [$covered, $total, $floor]) {
    if ($total === 0) {
        fwrite(STDERR, "the coverage report has zero executable {$kind}s\n");
        exit(1);
    }
    $percent = $covered / $total * 100;
    printf("%s coverage %.2f%% (%d of %d), floor %.0f%%\n", $kind, $percent, $covered, $total, $floor);
    $passed = $passed && $percent + 1e-9 >= $floor;
}
exit($passed ? 0 : 1);
