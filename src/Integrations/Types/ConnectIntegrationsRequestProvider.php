<?php

namespace Sequenzy\Integrations\Types;

enum ConnectIntegrationsRequestProvider: string
{
    case Polar = "polar";
    case Paddle = "paddle";
    case Dodo = "dodo";
    case Agentaos = "agentaos";
    case LemonSqueezy = "lemon_squeezy";
    case Whop = "whop";
    case Revenuecat = "revenuecat";
    case Waffo = "waffo";
    case Superwall = "superwall";
    case Adapty = "adapty";
    case Creem = "creem";
    case Chargebee = "chargebee";
    case Clerk = "clerk";
    case Posthog = "posthog";
    case Segment = "segment";
    case Mixpanel = "mixpanel";
    case Amplitude = "amplitude";
    case Affonso = "affonso";
    case Attio = "attio";
    case Sparkloop = "sparkloop";
}
