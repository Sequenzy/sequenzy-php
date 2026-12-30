<?php

namespace Sequenzy\Types;

enum SalesforceSettingsPhase: string
{
    case Lead = "Lead";
    case Contact = "Contact";
    case Cleanup = "cleanup";
}
