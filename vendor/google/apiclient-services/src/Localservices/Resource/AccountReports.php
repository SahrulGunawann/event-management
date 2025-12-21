<?php


namespace Google\Service\Localservices\Resource;

use Google\Service\Localservices\GoogleAdsHomeservicesLocalservicesV1SearchAccountReportsResponse;


class AccountReports extends \Google\Service\Resource
{
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleAdsHomeservicesLocalservicesV1SearchAccountReportsResponse::class);
  }
}


class_alias(AccountReports::class, 'Google_Service_Localservices_Resource_AccountReports');
