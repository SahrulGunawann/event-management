<?php


namespace Google\Service\MigrationCenterAPI;

class UploadFileInfo extends \Google\Model
{
  
  public $headers;
  
  public $signedUri;
  
  public $uriExpirationTime;

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setSignedUri($signedUri)
  {
    $this->signedUri = $signedUri;
  }
  
  public function getSignedUri()
  {
    return $this->signedUri;
  }
  
  public function setUriExpirationTime($uriExpirationTime)
  {
    $this->uriExpirationTime = $uriExpirationTime;
  }
  
  public function getUriExpirationTime()
  {
    return $this->uriExpirationTime;
  }
}


class_alias(UploadFileInfo::class, 'Google_Service_MigrationCenterAPI_UploadFileInfo');
