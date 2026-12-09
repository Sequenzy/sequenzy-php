<?php

namespace Sequenzy\Sequences\Types;

enum ListDraftsSequencesRequestStatus: string
{
    case Open = "open";
    case Applied = "applied";
    case Discarded = "discarded";
}
