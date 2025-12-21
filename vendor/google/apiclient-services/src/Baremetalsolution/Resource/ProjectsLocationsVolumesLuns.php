<?php


namespace Google\Service\Baremetalsolution\Resource;

use Google\Service\Baremetalsolution\EvictLunRequest;
use Google\Service\Baremetalsolution\ListLunsResponse;
use Google\Service\Baremetalsolution\Lun;
use Google\Service\Baremetalsolution\Operation;


class ProjectsLocationsVolumesLuns extends \Google\Service\Resource
{
  
  public function evict($name, EvictLunRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('evict', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Lun::class);
  }
  
  public function listProjectsLocationsVolumesLuns($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLunsResponse::class);
  }
}


class_alias(ProjectsLocationsVolumesLuns::class, 'Google_Service_Baremetalsolution_Resource_ProjectsLocationsVolumesLuns');
