<?php

namespace Sequenzy\Types;

enum SalesforceConfigScope: string
{
    case Leads = "leads";
    case Contacts = "contacts";
    case Both = "both";
}
