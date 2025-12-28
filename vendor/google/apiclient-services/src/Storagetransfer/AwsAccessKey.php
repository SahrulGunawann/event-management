<?php


namespace Google\Service\Storagetransfer;

class AwsAccessKey extends \Google\Model
{
  
  public $accessKeyId;
  
  public $secretAccessKey;

  
  public function setAccessKeyId($accessKeyId)
  {
    $this->accessKeyId = $accessKeyId;
  }
  
  public function getAccessKeyId()
  {
    return $this->accessKeyId;
  }
  
  public function setSecretAccessKey($secretAccessKey)
  {
    $this->secretAccessKey = $secretAccessKey;
  }
  
  public function getSecretAccessKey()
  {
    return $this->secretAccessKey;
  }
}


class_alias(AwsAccessKey::class, 'Google_Service_Storagetransfer_AwsAccessKey');
