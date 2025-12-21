<?php


namespace Google\Service\Localservices\Resource;

use Google\Service\Localservices\GoogleAdsHomeservicesLocalservicesV1SearchDetailedLeadReportsResponse;


class DetailedLeadReports extends \Google\Service\Resource
{
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleAdsHomeservicesLocalservicesV1SearchDetailedLeadReportsResponse::class);
  }
}


class_alias(DetailedLeadReports::class, 'Google_Service_Localservices_Resource_DetailedLeadReports');
