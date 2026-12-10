<?php

return [
    'commission_rate' => (float) env('MARKETPLACE_COMMISSION_RATE', 10),
    'minimum_withdrawal_balance' => (float) env('MINIMUM_WITHDRAWAL_BALANCE', 100),
];
