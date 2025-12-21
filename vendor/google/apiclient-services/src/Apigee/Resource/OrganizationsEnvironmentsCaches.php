<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsEnvironmentsCaches extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
}


class_alias(OrganizationsEnvironmentsCaches::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsCaches');
