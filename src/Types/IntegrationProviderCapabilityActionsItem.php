<?php

namespace Sequenzy\Types;

enum IntegrationProviderCapabilityActionsItem: string
{
    case Connect = "connect";
    case Disconnect = "disconnect";
    case EnableSync = "enable_sync";
    case DisableSync = "disable_sync";
    case SyncNow = "sync_now";
    case SyncProducts = "sync_products";
    case SetListTargeting = "set_list_targeting";
    case ActivatePixel = "activate_pixel";
    case UpdateAttioSettings = "update_attio_settings";
    case UpdateSalesforceSettings = "update_salesforce_settings";
    case UpdateAmplitudeSettings = "update_amplitude_settings";
}
