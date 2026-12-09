<?php

namespace Sequenzy\Sequences\Types;

enum CreateDraftSequencesRequestFormat: string
{
    case Readable = "readable";
    case Raw = "raw";
}
