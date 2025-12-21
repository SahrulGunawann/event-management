<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\Application;


class EnterprisesApplications extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Application::class);
  }
}


class_alias(EnterprisesApplications::class, 'Google_Service_AndroidManagement_Resource_EnterprisesApplications');
