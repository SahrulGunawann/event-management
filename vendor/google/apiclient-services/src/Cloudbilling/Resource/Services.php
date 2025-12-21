<?php


namespace Google\Service\Cloudbilling\Resource;

use Google\Service\Cloudbilling\ListServicesResponse;


class Services extends \Google\Service\Resource
{
  
  public function listServices($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListServicesResponse::class);
  }
}


class_alias(Services::class, 'Google_Service_Cloudbilling_Resource_Services');
