<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\ListBitbucketServerRepositoriesResponse;


class ProjectsLocationsBitbucketServerConfigsRepos extends \Google\Service\Resource
{
  
  public function listProjectsLocationsBitbucketServerConfigsRepos($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBitbucketServerRepositoriesResponse::class);
  }
}


class_alias(ProjectsLocationsBitbucketServerConfigsRepos::class, 'Google_Service_CloudBuild_Resource_ProjectsLocationsBitbucketServerConfigsRepos');
