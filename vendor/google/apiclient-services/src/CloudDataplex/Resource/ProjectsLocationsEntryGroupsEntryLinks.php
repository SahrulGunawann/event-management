<?php


namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\GoogleCloudDataplexV1EntryLink;


class ProjectsLocationsEntryGroupsEntryLinks extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDataplexV1EntryLink $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDataplexV1EntryLink::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleCloudDataplexV1EntryLink::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDataplexV1EntryLink::class);
  }
}


class_alias(ProjectsLocationsEntryGroupsEntryLinks::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsEntryGroupsEntryLinks');
