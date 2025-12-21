<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\InstanceTemplate;
use Google\Service\Compute\InstanceTemplateList;
use Google\Service\Compute\Operation;


class RegionInstanceTemplates extends \Google\Service\Resource
{
  
  public function delete($project, $region, $instanceTemplate, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'instanceTemplate' => $instanceTemplate];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $instanceTemplate, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'instanceTemplate' => $instanceTemplate];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InstanceTemplate::class);
  }
  
  public function insert($project, $region, InstanceTemplate $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionInstanceTemplates($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InstanceTemplateList::class);
  }
}


class_alias(RegionInstanceTemplates::class, 'Google_Service_Compute_Resource_RegionInstanceTemplates');
