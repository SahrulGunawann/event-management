<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\ListAuthorizedDomainsResponse;


class ProjectsLocationsAuthorizeddomains extends \Google\Service\Resource
{
  
  public function listProjectsLocationsAuthorizeddomains($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAuthorizedDomainsResponse::class);
  }
}


class_alias(ProjectsLocationsAuthorizeddomains::class, 'Google_Service_CloudRun_Resource_ProjectsLocationsAuthorizeddomains');
