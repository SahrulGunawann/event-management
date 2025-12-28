<?php


namespace Google\Service\SASPortalTesting\Resource;

use Google\Service\SASPortalTesting\SasPortalDeployment;


class Deployments extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SasPortalDeployment::class);
  }
}


class_alias(Deployments::class, 'Google_Service_SASPortalTesting_Resource_Deployments');
