<?php


namespace Google\Service\ServiceConsumerManagement\Resource;

use Google\Service\ServiceConsumerManagement\SearchTenancyUnitsResponse;


class Services extends \Google\Service\Resource
{
  
  public function search($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchTenancyUnitsResponse::class);
  }
}


class_alias(Services::class, 'Google_Service_ServiceConsumerManagement_Resource_Services');
