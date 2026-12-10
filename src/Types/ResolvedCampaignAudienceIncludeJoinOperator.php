<?php

namespace Sequenzy\Types;

enum ResolvedCampaignAudienceIncludeJoinOperator: string
{
    case And_ = "and";
    case Or_ = "or";
}
