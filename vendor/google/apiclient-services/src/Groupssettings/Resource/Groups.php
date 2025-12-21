<?php


namespace Google\Service\Groupssettings\Resource;

use Google\Service\Groupssettings\Groups as GroupsModel;


class Groups extends \Google\Service\Resource
{
  
  public function get($groupUniqueId, $optParams = [])
  {
    $params = ['groupUniqueId' => $groupUniqueId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GroupsModel::class);
  }
  
  public function patch($groupUniqueId, GroupsModel $postBody, $optParams = [])
  {
    $params = ['groupUniqueId' => $groupUniqueId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GroupsModel::class);
  }
  
  public function update($groupUniqueId, GroupsModel $postBody, $optParams = [])
  {
    $params = ['groupUniqueId' => $groupUniqueId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GroupsModel::class);
  }
}


class_alias(Groups::class, 'Google_Service_Groupssettings_Resource_Groups');
