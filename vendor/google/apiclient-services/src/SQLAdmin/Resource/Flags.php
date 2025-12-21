<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\FlagsListResponse;


class Flags extends \Google\Service\Resource
{
  
  public function listFlags($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FlagsListResponse::class);
  }
}


class_alias(Flags::class, 'Google_Service_SQLAdmin_Resource_Flags');
