<?php

namespace Sequenzy\Sequences\Types;

enum UpdateDraftSequencesRequestFormat: string
{
    case Readable = "readable";
    case Raw = "raw";
}
