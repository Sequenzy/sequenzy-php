<?php

namespace Sequenzy\Types;

enum WebsiteDnsRecordsRecordsItemType: string
{
    case Cname = "CNAME";
    case Txt = "TXT";
    case Mx = "MX";
}
