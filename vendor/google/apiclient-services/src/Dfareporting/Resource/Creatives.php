<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Creative;
use Google\Service\Dfareporting\CreativesListResponse;


class Creatives extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Creative::class);
  }
  
  public function insert($profileId, Creative $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Creative::class);
  }
  
  public function listCreatives($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CreativesListResponse::class);
  }
  
  public function patch($profileId, $id, Creative $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Creative::class);
  }
  
  public function update($profileId, Creative $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Creative::class);
  }
}


class_alias(Creatives::class, 'Google_Service_Dfareporting_Resource_Creatives');
