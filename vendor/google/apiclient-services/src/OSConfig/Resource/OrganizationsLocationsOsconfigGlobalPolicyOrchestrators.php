<?php


namespace Google\Service\OSConfig\Resource;

use Google\Service\OSConfig\GoogleCloudOsconfigV2ListPolicyOrchestratorsResponse;
use Google\Service\OSConfig\GoogleCloudOsconfigV2PolicyOrchestrator;
use Google\Service\OSConfig\Operation;


class OrganizationsLocationsOsconfigGlobalPolicyOrchestrators extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudOsconfigV2PolicyOrchestrator $postBody, $optParams = [])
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
    return $this->call('get', [$params], GoogleCloudOsconfigV2PolicyOrchestrator::class);
  }
  
  public function listOrganizationsLocationsOsconfigGlobalPolicyOrchestrators($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudOsconfigV2ListPolicyOrchestratorsResponse::class);
  }
  
  public function patch($name, GoogleCloudOsconfigV2PolicyOrchestrator $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(OrganizationsLocationsOsconfigGlobalPolicyOrchestrators::class, 'Google_Service_OSConfig_Resource_OrganizationsLocationsOsconfigGlobalPolicyOrchestrators');
