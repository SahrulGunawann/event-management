<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\ChangeLog;
use Google\Service\Dfareporting\ChangeLogsListResponse;


class ChangeLogs extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ChangeLog::class);
  }
  
  public function listChangeLogs($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ChangeLogsListResponse::class);
  }
}


class_alias(ChangeLogs::class, 'Google_Service_Dfareporting_Resource_ChangeLogs');
