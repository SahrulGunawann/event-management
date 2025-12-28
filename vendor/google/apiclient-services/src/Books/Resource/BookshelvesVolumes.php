<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Volumes as VolumesModel;


class BookshelvesVolumes extends \Google\Service\Resource
{
  
  public function listBookshelvesVolumes($userId, $shelf, $optParams = [])
  {
    $params = ['userId' => $userId, 'shelf' => $shelf];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VolumesModel::class);
  }
}


class_alias(BookshelvesVolumes::class, 'Google_Service_Books_Resource_BookshelvesVolumes');
