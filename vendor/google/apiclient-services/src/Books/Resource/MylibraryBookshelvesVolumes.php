<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Volumes as VolumesModel;


class MylibraryBookshelvesVolumes extends \Google\Service\Resource
{
  
  public function listMylibraryBookshelvesVolumes($shelf, $optParams = [])
  {
    $params = ['shelf' => $shelf];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VolumesModel::class);
  }
}


class_alias(MylibraryBookshelvesVolumes::class, 'Google_Service_Books_Resource_MylibraryBookshelvesVolumes');
