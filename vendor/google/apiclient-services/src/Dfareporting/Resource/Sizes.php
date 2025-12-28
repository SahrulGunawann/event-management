<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Size;
use Google\Service\Dfareporting\SizesListResponse;


class Sizes extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Size::class);
  }
  
  public function insert($profileId, Size $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Size::class);
  }
  
  public function listSizes($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SizesListResponse::class);
  }
}


class_alias(Sizes::class, 'Google_Service_Dfareporting_Resource_Sizes');
