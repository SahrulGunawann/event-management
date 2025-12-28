<?php


namespace Google\Service\Sasportal\Resource;

use Google\Service\Sasportal\SasPortalDeployment;


class Deployments extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SasPortalDeployment::class);
  }
}


class_alias(Deployments::class, 'Google_Service_Sasportal_Resource_Deployments');
