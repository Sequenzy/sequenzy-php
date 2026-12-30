<?php

namespace Sequenzy\Types;

enum LeadScoringConfigRulesItemEngagementName: string
{
    case EmailOpened = "email.opened";
    case EmailClicked = "email.clicked";
}
