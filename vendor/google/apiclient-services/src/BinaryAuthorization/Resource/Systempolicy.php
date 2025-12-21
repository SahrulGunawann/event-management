<?php


namespace Google\Service\BinaryAuthorization\Resource;

use Google\Service\BinaryAuthorization\Policy;


class Systempolicy extends \Google\Service\Resource
{
  
  public function getPolicy($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getPolicy', [$params], Policy::class);
  }
}


class_alias(Systempolicy::class, 'Google_Service_BinaryAuthorization_Resource_Systempolicy');
