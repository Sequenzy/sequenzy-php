<?php

namespace Sequenzy\Types;

enum SalesforceConfigMappingsItemDirection: string
{
    case Pull = "pull";
    case Push = "push";
}
