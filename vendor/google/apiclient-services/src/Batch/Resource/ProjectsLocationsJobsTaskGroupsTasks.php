<?php


namespace Google\Service\Batch\Resource;

use Google\Service\Batch\ListTasksResponse;
use Google\Service\Batch\Task;


class ProjectsLocationsJobsTaskGroupsTasks extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Task::class);
  }
  
  public function listProjectsLocationsJobsTaskGroupsTasks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTasksResponse::class);
  }
}


class_alias(ProjectsLocationsJobsTaskGroupsTasks::class, 'Google_Service_Batch_Resource_ProjectsLocationsJobsTaskGroupsTasks');
