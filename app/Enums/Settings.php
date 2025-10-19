<?php

namespace App\Enums;

enum Settings
{
    // GHL Integration
    const GHL_INTEGRATION = 'ghl_integration';
    
    // Zoho Integration
    const ZOHO_INTEGRATION = 'zoho_integration';
    
    // Other integrations (add more as needed)
    const OTHER_INTEGRATION = 'other_integration';
    
    // Common keys (optional)
    const COMMON_GKEY = 'common_gkey';
}
