<?php


namespace Google\Service\SecurityPosture\Resource;

use Google\Service\SecurityPosture\ExtractPostureRequest;
use Google\Service\SecurityPosture\ListPostureRevisionsResponse;
use Google\Service\SecurityPosture\ListPosturesResponse;
use Google\Service\SecurityPosture\Operation;
use Google\Service\SecurityPosture\Posture;


class OrganizationsLocationsPostures extends \Google\Service\Resource
{
  
  public function create($parent, Posture $postBody, $optParams = [])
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
  
  public function extract($parent, ExtractPostureRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('extract', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Posture::class);
  }
  
  public function listOrganizationsLocationsPostures($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPosturesResponse::class);
  }
  
  public function listRevisions($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('listRevisions', [$params], ListPostureRevisionsResponse::class);
  }
  
  public function patch($name, Posture $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(OrganizationsLocationsPostures::class, 'Google_Service_SecurityPosture_Resource_OrganizationsLocationsPostures');
