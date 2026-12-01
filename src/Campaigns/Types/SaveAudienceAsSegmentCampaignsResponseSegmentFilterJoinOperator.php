<?php

namespace Sequenzy\Campaigns\Types;

enum SaveAudienceAsSegmentCampaignsResponseSegmentFilterJoinOperator: string
{
    case And_ = "and";
    case Or_ = "or";
}
