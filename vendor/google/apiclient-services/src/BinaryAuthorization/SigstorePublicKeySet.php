<?php


namespace Google\Service\BinaryAuthorization;

class SigstorePublicKeySet extends \Google\Collection
{
  protected $collection_key = 'publicKeys';
  protected $publicKeysType = SigstorePublicKey::class;
  protected $publicKeysDataType = 'array';

  
  public function setPublicKeys($publicKeys)
  {
    $this->publicKeys = $publicKeys;
  }
  
  public function getPublicKeys()
  {
    return $this->publicKeys;
  }
}


class_alias(SigstorePublicKeySet::class, 'Google_Service_BinaryAuthorization_SigstorePublicKeySet');
