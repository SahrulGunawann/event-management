<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\JwtInsertResponse;
use Google\Service\Walletobjects\JwtResource;


class Jwt extends \Google\Service\Resource
{
  
  public function insert(JwtResource $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], JwtInsertResponse::class);
  }
}


class_alias(Jwt::class, 'Google_Service_Walletobjects_Resource_Jwt');
