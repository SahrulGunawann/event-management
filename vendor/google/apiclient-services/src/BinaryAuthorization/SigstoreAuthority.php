<?php


namespace Google\Service\BinaryAuthorization;

class SigstoreAuthority extends \Google\Model
{
  
  public $displayName;
  protected $publicKeySetType = SigstorePublicKeySet::class;
  protected $publicKeySetDataType = '';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPublicKeySet(SigstorePublicKeySet $publicKeySet)
  {
    $this->publicKeySet = $publicKeySet;
  }
  
  public function getPublicKeySet()
  {
    return $this->publicKeySet;
  }
}


class_alias(SigstoreAuthority::class, 'Google_Service_BinaryAuthorization_SigstoreAuthority');
