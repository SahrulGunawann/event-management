<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1PublicJwkSet extends \Google\Collection
{
  protected $collection_key = 'keys';
  protected $keysType = GoogleFirebaseAppcheckV1PublicJwk::class;
  protected $keysDataType = 'array';

  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
  }
}


class_alias(GoogleFirebaseAppcheckV1PublicJwkSet::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1PublicJwkSet');
