<?php


namespace Google\Service\BinaryAuthorization\Resource;

use Google\Service\BinaryAuthorization\Policy;


class Projects extends \Google\Service\Resource
{
  
  public function getPolicy($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getPolicy', [$params], Policy::class);
  }
  
  public function updatePolicy($name, Policy $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updatePolicy', [$params], Policy::class);
  }
}


class_alias(Projects::class, 'Google_Service_BinaryAuthorization_Resource_Projects');
