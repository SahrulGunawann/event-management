<?php


namespace Google\Service\CloudSearch;

class SigningKeyPossessorProto extends \Google\Model
{
  
  public $keymasterKeyType;
  
  public $serializedVerificationKey;
  
  public $serializedVerificationKeyset;

  
  public function setKeymasterKeyType($keymasterKeyType)
  {
    $this->keymasterKeyType = $keymasterKeyType;
  }
  
  public function getKeymasterKeyType()
  {
    return $this->keymasterKeyType;
  }
  
  public function setSerializedVerificationKey($serializedVerificationKey)
  {
    $this->serializedVerificationKey = $serializedVerificationKey;
  }
  
  public function getSerializedVerificationKey()
  {
    return $this->serializedVerificationKey;
  }
  
  public function setSerializedVerificationKeyset($serializedVerificationKeyset)
  {
    $this->serializedVerificationKeyset = $serializedVerificationKeyset;
  }
  
  public function getSerializedVerificationKeyset()
  {
    return $this->serializedVerificationKeyset;
  }
}


class_alias(SigningKeyPossessorProto::class, 'Google_Service_CloudSearch_SigningKeyPossessorProto');
