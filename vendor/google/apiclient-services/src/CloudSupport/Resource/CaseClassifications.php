<?php


namespace Google\Service\CloudSupport\Resource;

use Google\Service\CloudSupport\SearchCaseClassificationsResponse;


class CaseClassifications extends \Google\Service\Resource
{
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchCaseClassificationsResponse::class);
  }
}


class_alias(CaseClassifications::class, 'Google_Service_CloudSupport_Resource_CaseClassifications');
