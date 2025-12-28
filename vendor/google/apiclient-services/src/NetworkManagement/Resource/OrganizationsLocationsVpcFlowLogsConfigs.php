<?php


namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\ListVpcFlowLogsConfigsResponse;
use Google\Service\NetworkManagement\Operation;
use Google\Service\NetworkManagement\VpcFlowLogsConfig;


class OrganizationsLocationsVpcFlowLogsConfigs extends \Google\Service\Resource
{
  
  public function create($parent, VpcFlowLogsConfig $postBody, $optParams = [])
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
    return $this->call('get', [$params], VpcFlowLogsConfig::class);
  }
  
  public function listOrganizationsLocationsVpcFlowLogsConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListVpcFlowLogsConfigsResponse::class);
  }
  
  public function patch($name, VpcFlowLogsConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(OrganizationsLocationsVpcFlowLogsConfigs::class, 'Google_Service_NetworkManagement_Resource_OrganizationsLocationsVpcFlowLogsConfigs');
