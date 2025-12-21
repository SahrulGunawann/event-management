<?php


namespace Google\Service\BinaryAuthorization;

class PkixPublicKeySet extends \Google\Collection
{
  protected $collection_key = 'pkixPublicKeys';
  protected $pkixPublicKeysType = PkixPublicKey::class;
  protected $pkixPublicKeysDataType = 'array';

  
  public function setPkixPublicKeys($pkixPublicKeys)
  {
    $this->pkixPublicKeys = $pkixPublicKeys;
  }
  
  public function getPkixPublicKeys()
  {
    return $this->pkixPublicKeys;
  }
}


class_alias(PkixPublicKeySet::class, 'Google_Service_BinaryAuthorization_PkixPublicKeySet');
