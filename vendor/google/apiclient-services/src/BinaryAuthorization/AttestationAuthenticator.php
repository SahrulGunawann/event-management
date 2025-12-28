<?php


namespace Google\Service\BinaryAuthorization;

class AttestationAuthenticator extends \Google\Model
{
  
  public $displayName;
  protected $pkixPublicKeySetType = PkixPublicKeySet::class;
  protected $pkixPublicKeySetDataType = '';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPkixPublicKeySet(PkixPublicKeySet $pkixPublicKeySet)
  {
    $this->pkixPublicKeySet = $pkixPublicKeySet;
  }
  
  public function getPkixPublicKeySet()
  {
    return $this->pkixPublicKeySet;
  }
}


class_alias(AttestationAuthenticator::class, 'Google_Service_BinaryAuthorization_AttestationAuthenticator');
