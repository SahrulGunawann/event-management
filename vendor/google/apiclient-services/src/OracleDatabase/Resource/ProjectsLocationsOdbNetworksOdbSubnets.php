<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListOdbSubnetsResponse;
use Google\Service\OracleDatabase\OdbSubnet;
use Google\Service\OracleDatabase\Operation;


class ProjectsLocationsOdbNetworksOdbSubnets extends \Google\Service\Resource
{
  
  public function create($parent, OdbSubnet $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OdbSubnet::class);
  }
  
  public function listProjectsLocationsOdbNetworksOdbSubnets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOdbSubnetsResponse::class);
  }
}


class_alias(ProjectsLocationsOdbNetworksOdbSubnets::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsOdbNetworksOdbSubnets');
