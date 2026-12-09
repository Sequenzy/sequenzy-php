<?php

namespace Sequenzy\Sequences\Types;

enum RestoreVersionSequencesResponseMode: string
{
    case Draft = "draft";
    case Applied = "applied";
}
