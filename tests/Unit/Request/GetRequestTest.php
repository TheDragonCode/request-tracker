<?php

declare(strict_types=1);

use DragonCode\RequestTracker\TrackerRequest;

it('returns the same Request instance via getRequest()', function () {
    $request   = makeRequest();
    $telemetry = new TrackerRequest($request);

    expect($telemetry->getRequest())->toBe($request);
});
