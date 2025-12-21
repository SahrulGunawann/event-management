<?php


namespace Google\Service\Iam;

class CreateServiceAccountKeyRequest extends \Google\Model
{
  
  public $keyAlgorithm;
  
  public $privateKeyType;

  
  public function setKeyAlgorithm($keyAlgorithm)
  {
    $this->keyAlgorithm = $keyAlgorithm;
  }
  
  public function getKeyAlgorithm()
  {
    return $this->keyAlgorithm;
  }
  
  public function setPrivateKeyType($privateKeyType)
  {
    $this->privateKeyType = $privateKeyType;
  }
  
  public function getPrivateKeyType()
  {
    return $this->privateKeyType;
  }
}


class_alias(CreateServiceAccountKeyRequest::class, 'Google_Service_Iam_CreateServiceAccountKeyRequest');
