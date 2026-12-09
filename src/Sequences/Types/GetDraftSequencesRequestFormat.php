<?php

namespace Sequenzy\Sequences\Types;

enum GetDraftSequencesRequestFormat: string
{
    case Readable = "readable";
    case Raw = "raw";
}
