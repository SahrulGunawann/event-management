<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\Announcement;
use Google\Service\VMwareEngine\ListAnnouncementsResponse;


class ProjectsLocationsAnnouncements extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Announcement::class);
  }
  
  public function listProjectsLocationsAnnouncements($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAnnouncementsResponse::class);
  }
}


class_alias(ProjectsLocationsAnnouncements::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsAnnouncements');
