<?php


namespace Google\Service\VMMigrationService\Resource;

use Google\Service\VMMigrationService\DatacenterConnector;
use Google\Service\VMMigrationService\ListDatacenterConnectorsResponse;
use Google\Service\VMMigrationService\Operation;
use Google\Service\VMMigrationService\UpgradeApplianceRequest;


class ProjectsLocationsSourcesDatacenterConnectors extends \Google\Service\Resource
{
  
  public function create($parent, DatacenterConnector $postBody, $optParams = [])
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
    return $this->call('get', [$params], DatacenterConnector::class);
  }
  
  public function listProjectsLocationsSourcesDatacenterConnectors($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDatacenterConnectorsResponse::class);
  }
  
  public function upgradeAppliance($datacenterConnector, UpgradeApplianceRequest $postBody, $optParams = [])
  {
    $params = ['datacenterConnector' => $datacenterConnector, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upgradeAppliance', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsSourcesDatacenterConnectors::class, 'Google_Service_VMMigrationService_Resource_ProjectsLocationsSourcesDatacenterConnectors');
