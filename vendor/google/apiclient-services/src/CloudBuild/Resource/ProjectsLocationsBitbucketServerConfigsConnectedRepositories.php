<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\BatchCreateBitbucketServerConnectedRepositoriesRequest;
use Google\Service\CloudBuild\Operation;


class ProjectsLocationsBitbucketServerConfigsConnectedRepositories extends \Google\Service\Resource
{
  
  public function batchCreate($parent, BatchCreateBitbucketServerConnectedRepositoriesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCreate', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBitbucketServerConfigsConnectedRepositories::class, 'Google_Service_CloudBuild_Resource_ProjectsLocationsBitbucketServerConfigsConnectedRepositories');
