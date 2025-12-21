<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DirectorySite;
use Google\Service\Dfareporting\DirectorySitesListResponse;


class DirectorySites extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DirectorySite::class);
  }
  
  public function insert($profileId, DirectorySite $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], DirectorySite::class);
  }
  
  public function listDirectorySites($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DirectorySitesListResponse::class);
  }
}


class_alias(DirectorySites::class, 'Google_Service_Dfareporting_Resource_DirectorySites');
