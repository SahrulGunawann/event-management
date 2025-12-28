<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\DownloadAccesses;
use Google\Service\Books\RequestAccessData;
use Google\Service\Books\Usersettings;
use Google\Service\Books\Volumes as VolumesModel;


class Myconfig extends \Google\Service\Resource
{
  
  public function getUserSettings($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getUserSettings', [$params], Usersettings::class);
  }
  
  public function releaseDownloadAccess($cpksver, $volumeIds, $optParams = [])
  {
    $params = ['cpksver' => $cpksver, 'volumeIds' => $volumeIds];
    $params = array_merge($params, $optParams);
    return $this->call('releaseDownloadAccess', [$params], DownloadAccesses::class);
  }
  
  public function requestAccess($cpksver, $nonce, $source, $volumeId, $optParams = [])
  {
    $params = ['cpksver' => $cpksver, 'nonce' => $nonce, 'source' => $source, 'volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('requestAccess', [$params], RequestAccessData::class);
  }
  
  public function syncVolumeLicenses($cpksver, $nonce, $source, $optParams = [])
  {
    $params = ['cpksver' => $cpksver, 'nonce' => $nonce, 'source' => $source];
    $params = array_merge($params, $optParams);
    return $this->call('syncVolumeLicenses', [$params], VolumesModel::class);
  }
  
  public function updateUserSettings(Usersettings $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateUserSettings', [$params], Usersettings::class);
  }
}


class_alias(Myconfig::class, 'Google_Service_Books_Resource_Myconfig');
