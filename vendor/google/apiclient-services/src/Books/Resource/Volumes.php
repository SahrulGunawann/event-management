<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Volume;
use Google\Service\Books\Volumes as VolumesModel;


class Volumes extends \Google\Service\Resource
{
  
  public function get($volumeId, $optParams = [])
  {
    $params = ['volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Volume::class);
  }
  
  public function listVolumes($q, $optParams = [])
  {
    $params = ['q' => $q];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VolumesModel::class);
  }
}


class_alias(Volumes::class, 'Google_Service_Books_Resource_Volumes');
