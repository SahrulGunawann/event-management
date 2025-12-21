<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\PostalCode;
use Google\Service\Dfareporting\PostalCodesListResponse;


class PostalCodes extends \Google\Service\Resource
{
  
  public function get($profileId, $code, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'code' => $code];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PostalCode::class);
  }
  
  public function listPostalCodes($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PostalCodesListResponse::class);
  }
}


class_alias(PostalCodes::class, 'Google_Service_Dfareporting_Resource_PostalCodes');
