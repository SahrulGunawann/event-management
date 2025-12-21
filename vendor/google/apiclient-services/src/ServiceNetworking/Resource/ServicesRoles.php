<?php


namespace Google\Service\ServiceNetworking\Resource;

use Google\Service\ServiceNetworking\AddRolesRequest;
use Google\Service\ServiceNetworking\Operation;


class ServicesRoles extends \Google\Service\Resource
{
  
  public function add($parent, AddRolesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('add', [$params], Operation::class);
  }
}


class_alias(ServicesRoles::class, 'Google_Service_ServiceNetworking_Resource_ServicesRoles');
