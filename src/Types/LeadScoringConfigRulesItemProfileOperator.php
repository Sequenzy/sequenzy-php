<?php

namespace Sequenzy\Types;

enum LeadScoringConfigRulesItemProfileOperator: string
{
    case Equals = "equals";
    case Contains = "contains";
    case Gte = "gte";
    case Lte = "lte";
    case Exists = "exists";
}
