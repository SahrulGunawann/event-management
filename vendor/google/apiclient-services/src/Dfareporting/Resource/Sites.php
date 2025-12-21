<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Site;
use Google\Service\Dfareporting\SitesListResponse;


class Sites extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Site::class);
  }
  
  public function insert($profileId, Site $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Site::class);
  }
  
  public function listSites($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SitesListResponse::class);
  }
  
  public function patch($profileId, $id, Site $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Site::class);
  }
  
  public function update($profileId, Site $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Site::class);
  }
}


class_alias(Sites::class, 'Google_Service_Dfareporting_Resource_Sites');
