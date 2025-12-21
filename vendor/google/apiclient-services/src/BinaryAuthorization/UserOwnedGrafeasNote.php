<?php


namespace Google\Service\BinaryAuthorization;

class UserOwnedGrafeasNote extends \Google\Collection
{
  protected $collection_key = 'publicKeys';
  
  public $delegationServiceAccountEmail;
  
  public $noteReference;
  protected $publicKeysType = AttestorPublicKey::class;
  protected $publicKeysDataType = 'array';

  
  public function setDelegationServiceAccountEmail($delegationServiceAccountEmail)
  {
    $this->delegationServiceAccountEmail = $delegationServiceAccountEmail;
  }
  
  public function getDelegationServiceAccountEmail()
  {
    return $this->delegationServiceAccountEmail;
  }
  
  public function setNoteReference($noteReference)
  {
    $this->noteReference = $noteReference;
  }
  
  public function getNoteReference()
  {
    return $this->noteReference;
  }
  
  public function setPublicKeys($publicKeys)
  {
    $this->publicKeys = $publicKeys;
  }
  
  public function getPublicKeys()
  {
    return $this->publicKeys;
  }
}


class_alias(UserOwnedGrafeasNote::class, 'Google_Service_BinaryAuthorization_UserOwnedGrafeasNote');
