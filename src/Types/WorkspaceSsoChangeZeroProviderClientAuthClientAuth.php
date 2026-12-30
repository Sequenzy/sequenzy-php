<?php

namespace Sequenzy\Types;

enum WorkspaceSsoChangeZeroProviderClientAuthClientAuth: string
{
    case ClientSecretBasic = "client_secret_basic";
    case ClientSecretPost = "client_secret_post";
}
