<?php


namespace Google\Service\SecurityPosture\Resource;

use Google\Service\SecurityPosture\ListPostureDeploymentsResponse;
use Google\Service\SecurityPosture\Operation;
use Google\Service\SecurityPosture\PostureDeployment;


class OrganizationsLocationsPostureDeployments extends \Google\Service\Resource
{
  
  public function create($parent, PostureDeployment $postBody, $optParams = [])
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
    return $this->call('get', [$params], PostureDeployment::class);
  }
  
  public function listOrganizationsLocationsPostureDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPostureDeploymentsResponse::class);
  }
  
  public function patch($name, PostureDeployment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(OrganizationsLocationsPostureDeployments::class, 'Google_Service_SecurityPosture_Resource_OrganizationsLocationsPostureDeployments');
