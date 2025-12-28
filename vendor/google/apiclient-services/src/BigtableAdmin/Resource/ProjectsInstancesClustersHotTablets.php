<?php


namespace Google\Service\BigtableAdmin\Resource;

use Google\Service\BigtableAdmin\ListHotTabletsResponse;


class ProjectsInstancesClustersHotTablets extends \Google\Service\Resource
{
  
  public function listProjectsInstancesClustersHotTablets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListHotTabletsResponse::class);
  }
}


class_alias(ProjectsInstancesClustersHotTablets::class, 'Google_Service_BigtableAdmin_Resource_ProjectsInstancesClustersHotTablets');
