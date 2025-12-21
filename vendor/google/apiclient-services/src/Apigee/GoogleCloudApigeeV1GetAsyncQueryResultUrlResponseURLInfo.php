<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GetAsyncQueryResultUrlResponseURLInfo extends \Google\Model
{
  
  public $md5;
  
  public $sizeBytes;
  
  public $uri;

  
  public function setMd5($md5)
  {
    $this->md5 = $md5;
  }
  
  public function getMd5()
  {
    return $this->md5;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudApigeeV1GetAsyncQueryResultUrlResponseURLInfo::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GetAsyncQueryResultUrlResponseURLInfo');
