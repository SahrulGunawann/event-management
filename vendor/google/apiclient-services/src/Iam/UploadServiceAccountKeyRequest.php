<?php


namespace Google\Service\Iam;

class UploadServiceAccountKeyRequest extends \Google\Model
{
  
  public $publicKeyData;

  
  public function setPublicKeyData($publicKeyData)
  {
    $this->publicKeyData = $publicKeyData;
  }
  
  public function getPublicKeyData()
  {
    return $this->publicKeyData;
  }
}


class_alias(UploadServiceAccountKeyRequest::class, 'Google_Service_Iam_UploadServiceAccountKeyRequest');
