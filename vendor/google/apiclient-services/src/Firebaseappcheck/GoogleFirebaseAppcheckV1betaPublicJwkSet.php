<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaPublicJwkSet extends \Google\Collection
{
  protected $collection_key = 'keys';
  protected $keysType = GoogleFirebaseAppcheckV1betaPublicJwk::class;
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


class_alias(GoogleFirebaseAppcheckV1betaPublicJwkSet::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaPublicJwkSet');
