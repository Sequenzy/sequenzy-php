<?php

namespace Sequenzy\Sequences\Types;

enum GetVersionSequencesRequestFormat: string
{
    case Readable = "readable";
    case Raw = "raw";
}
