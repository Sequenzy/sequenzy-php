<?php

namespace Sequenzy\Types;

enum CampaignRejectionCategory: string
{
    case ContentNotAllowed = "content_not_allowed";
    case AudienceConsent = "audience_consent";
    case FixableContent = "fixable_content";
    case Other = "other";
    case NoReply = "no_reply";
}
