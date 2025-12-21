<?php


namespace Google\Service\GroupsMigration\Resource;

use Google\Service\GroupsMigration\Groups;


class Archive extends \Google\Service\Resource
{
  
  public function insert($groupId, $optParams = [])
  {
    $params = ['groupId' => $groupId];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Groups::class);
  }
}


class_alias(Archive::class, 'Google_Service_GroupsMigration_Resource_Archive');
