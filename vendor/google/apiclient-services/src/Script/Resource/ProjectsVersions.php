<?php


namespace Google\Service\Script\Resource;

use Google\Service\Script\ListVersionsResponse;
use Google\Service\Script\Version;


class ProjectsVersions extends \Google\Service\Resource
{
  
  public function create($scriptId, Version $postBody, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Version::class);
  }
  
  public function get($scriptId, $versionNumber, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'versionNumber' => $versionNumber];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Version::class);
  }
  
  public function listProjectsVersions($scriptId, $optParams = [])
  {
    $params = ['scriptId' => $scriptId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListVersionsResponse::class);
  }
}


class_alias(ProjectsVersions::class, 'Google_Service_Script_Resource_ProjectsVersions');
