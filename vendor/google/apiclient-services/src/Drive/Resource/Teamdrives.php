<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\TeamDrive;
use Google\Service\Drive\TeamDriveList;


class Teamdrives extends \Google\Service\Resource
{
  
  public function create($requestId, TeamDrive $postBody, $optParams = [])
  {
    $params = ['requestId' => $requestId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], TeamDrive::class);
  }
  
  public function delete($teamDriveId, $optParams = [])
  {
    $params = ['teamDriveId' => $teamDriveId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($teamDriveId, $optParams = [])
  {
    $params = ['teamDriveId' => $teamDriveId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TeamDrive::class);
  }
  
  public function listTeamdrives($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TeamDriveList::class);
  }
  
  public function update($teamDriveId, TeamDrive $postBody, $optParams = [])
  {
    $params = ['teamDriveId' => $teamDriveId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], TeamDrive::class);
  }
}


class_alias(Teamdrives::class, 'Google_Service_Drive_Resource_Teamdrives');
