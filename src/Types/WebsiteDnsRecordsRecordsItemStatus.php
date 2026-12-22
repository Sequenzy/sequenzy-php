<?php

namespace Sequenzy\Types;

enum WebsiteDnsRecordsRecordsItemStatus: string
{
    case Pending = "pending";
    case Verified = "verified";
    case Misconfigured = "misconfigured";
}
