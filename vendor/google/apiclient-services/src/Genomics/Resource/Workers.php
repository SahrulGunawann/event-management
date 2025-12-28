<?php


namespace Google\Service\Genomics\Resource;

use Google\Service\Genomics\CheckInRequest;
use Google\Service\Genomics\CheckInResponse;


class Workers extends \Google\Service\Resource
{
  
  public function checkIn($id, CheckInRequest $postBody, $optParams = [])
  {
    $params = ['id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('checkIn', [$params], CheckInResponse::class);
  }
}


class_alias(Workers::class, 'Google_Service_Genomics_Resource_Workers');
