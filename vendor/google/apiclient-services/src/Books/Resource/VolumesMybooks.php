<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Volumes as VolumesModel;


class VolumesMybooks extends \Google\Service\Resource
{
  
  public function listVolumesMybooks($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VolumesModel::class);
  }
}


class_alias(VolumesMybooks::class, 'Google_Service_Books_Resource_VolumesMybooks');
