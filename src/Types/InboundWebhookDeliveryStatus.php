<?php

namespace Sequenzy\Types;

enum InboundWebhookDeliveryStatus: string
{
    case Processed = "processed";
    case CapturedSample = "captured_sample";
    case SkippedPaused = "skipped_paused";
    case Failed = "failed";
}
