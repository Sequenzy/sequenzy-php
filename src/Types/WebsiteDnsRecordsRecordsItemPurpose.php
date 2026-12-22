<?php

namespace Sequenzy\Types;

enum WebsiteDnsRecordsRecordsItemPurpose: string
{
    case Dkim = "dkim";
    case DkimSpare = "dkim_spare";
    case ReturnPath = "return_path";
    case SesReturnPath = "ses_return_path";
    case Dmarc = "dmarc";
    case Tracking = "tracking";
}
