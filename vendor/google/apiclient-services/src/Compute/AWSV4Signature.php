<?php


namespace Google\Service\Compute;

class AWSV4Signature extends \Google\Model
{
  
  public $accessKey;
  
  public $accessKeyId;
  
  public $accessKeyVersion;
  
  public $originRegion;

  
  public function setAccessKey($accessKey)
  {
    $this->accessKey = $accessKey;
  }
  
  public function getAccessKey()
  {
    return $this->accessKey;
  }
  
  public function setAccessKeyId($accessKeyId)
  {
    $this->accessKeyId = $accessKeyId;
  }
  
  public function getAccessKeyId()
  {
    return $this->accessKeyId;
  }
  
  public function setAccessKeyVersion($accessKeyVersion)
  {
    $this->accessKeyVersion = $accessKeyVersion;
  }
  
  public function getAccessKeyVersion()
  {
    return $this->accessKeyVersion;
  }
  
  public function setOriginRegion($originRegion)
  {
    $this->originRegion = $originRegion;
  }
  
  public function getOriginRegion()
  {
    return $this->originRegion;
  }
}


class_alias(AWSV4Signature::class, 'Google_Service_Compute_AWSV4Signature');
