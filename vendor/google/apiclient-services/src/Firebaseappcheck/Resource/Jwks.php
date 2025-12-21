<?php


namespace Google\Service\Firebaseappcheck\Resource;

use Google\Service\Firebaseappcheck\GoogleFirebaseAppcheckV1PublicJwkSet;


class Jwks extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleFirebaseAppcheckV1PublicJwkSet::class);
  }
}


class_alias(Jwks::class, 'Google_Service_Firebaseappcheck_Resource_Jwks');
