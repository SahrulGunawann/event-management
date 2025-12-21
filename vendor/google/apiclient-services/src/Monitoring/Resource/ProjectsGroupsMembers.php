<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListGroupMembersResponse;


class ProjectsGroupsMembers extends \Google\Service\Resource
{
  
  public function listProjectsGroupsMembers($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGroupMembersResponse::class);
  }
}


class_alias(ProjectsGroupsMembers::class, 'Google_Service_Monitoring_Resource_ProjectsGroupsMembers');
