<?php

namespace Sequenzy\Integrations\Types;

enum DisconnectIntegrationsResponseProvider: string
{
    case LemonSqueezy = "lemon_squeezy";
    case Sparkloop = "sparkloop";
    case Salesforce = "salesforce";
    case Waffo = "waffo";
}
