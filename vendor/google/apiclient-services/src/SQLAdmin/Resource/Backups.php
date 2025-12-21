<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\Backup;
use Google\Service\SQLAdmin\ListBackupsResponse;
use Google\Service\SQLAdmin\Operation;


class Backups extends \Google\Service\Resource
{
  
  public function CreateBackup($parent, Backup $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('CreateBackup', [$params], Operation::class);
  }
  
  public function DeleteBackup($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('DeleteBackup', [$params], Operation::class);
  }
  
  public function GetBackup($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('GetBackup', [$params], Backup::class);
  }
  
  public function ListBackups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('ListBackups', [$params], ListBackupsResponse::class);
  }
  
  public function UpdateBackup($name, Backup $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('UpdateBackup', [$params], Operation::class);
  }
}


class_alias(Backups::class, 'Google_Service_SQLAdmin_Resource_Backups');
