<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\BillingRatesListResponse;


class BillingRates extends \Google\Service\Resource
{
  
  public function listBillingRates($profileId, $billingProfileId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'billingProfileId' => $billingProfileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BillingRatesListResponse::class);
  }
}


class_alias(BillingRates::class, 'Google_Service_Dfareporting_Resource_BillingRates');
