<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\BatchCreateGitLabConnectedRepositoriesRequest;
use Google\Service\CloudBuild\Operation;


class ProjectsLocationsGitLabConfigsConnectedRepositories extends \Google\Service\Resource
{
  
  public function batchCreate($parent, BatchCreateGitLabConnectedRepositoriesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCreate', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsGitLabConfigsConnectedRepositories::class, 'Google_Service_CloudBuild_Resource_ProjectsLocationsGitLabConfigsConnectedRepositories');
