<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\Drive;
use Google\Service\Drive\DriveList;


class Drives extends \Google\Service\Resource
{
  
  public function create($requestId, Drive $postBody, $optParams = [])
  {
    $params = ['requestId' => $requestId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Drive::class);
  }
  
  public function delete($driveId, $optParams = [])
  {
    $params = ['driveId' => $driveId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($driveId, $optParams = [])
  {
    $params = ['driveId' => $driveId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Drive::class);
  }
  
  public function hide($driveId, $optParams = [])
  {
    $params = ['driveId' => $driveId];
    $params = array_merge($params, $optParams);
    return $this->call('hide', [$params], Drive::class);
  }
  
  public function listDrives($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DriveList::class);
  }
  
  public function unhide($driveId, $optParams = [])
  {
    $params = ['driveId' => $driveId];
    $params = array_merge($params, $optParams);
    return $this->call('unhide', [$params], Drive::class);
  }
  
  public function update($driveId, Drive $postBody, $optParams = [])
  {
    $params = ['driveId' => $driveId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Drive::class);
  }
}


class_alias(Drives::class, 'Google_Service_Drive_Resource_Drives');
