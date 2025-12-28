<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Volumes as VolumesModel;


class VolumesAssociated extends \Google\Service\Resource
{
  
  public function listVolumesAssociated($volumeId, $optParams = [])
  {
    $params = ['volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VolumesModel::class);
  }
}


class_alias(VolumesAssociated::class, 'Google_Service_Books_Resource_VolumesAssociated');
