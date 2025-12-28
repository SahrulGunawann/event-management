<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\ListRevisionsResponse;
use Google\Service\CloudRun\Revision;
use Google\Service\CloudRun\Status;


class NamespacesRevisions extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Status::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Revision::class);
  }
  
  public function listNamespacesRevisions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRevisionsResponse::class);
  }
}


class_alias(NamespacesRevisions::class, 'Google_Service_CloudRun_Resource_NamespacesRevisions');
