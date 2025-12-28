<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\ListGitLabRepositoriesResponse;


class ProjectsLocationsGitLabConfigsRepos extends \Google\Service\Resource
{
  
  public function listProjectsLocationsGitLabConfigsRepos($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGitLabRepositoriesResponse::class);
  }
}


class_alias(ProjectsLocationsGitLabConfigsRepos::class, 'Google_Service_CloudBuild_Resource_ProjectsLocationsGitLabConfigsRepos');
