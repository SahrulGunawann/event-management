<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Alias;
use Google\Service\Directory\Aliases;


class GroupsAliases extends \Google\Service\Resource
{
  
  public function delete($groupKey, $alias, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'alias' => $alias];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($groupKey, Alias $postBody, $optParams = [])
  {
    $params = ['groupKey' => $groupKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Alias::class);
  }
  
  public function listGroupsAliases($groupKey, $optParams = [])
  {
    $params = ['groupKey' => $groupKey];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Aliases::class);
  }
}


class_alias(GroupsAliases::class, 'Google_Service_Directory_Resource_GroupsAliases');
