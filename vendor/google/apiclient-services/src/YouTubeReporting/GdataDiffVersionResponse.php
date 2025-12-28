<?php


namespace Google\Service\YouTubeReporting;

class GdataDiffVersionResponse extends \Google\Model
{
  
  public $objectSizeBytes;
  
  public $objectVersion;

  
  public function setObjectSizeBytes($objectSizeBytes)
  {
    $this->objectSizeBytes = $objectSizeBytes;
  }
  
  public function getObjectSizeBytes()
  {
    return $this->objectSizeBytes;
  }
  
  public function setObjectVersion($objectVersion)
  {
    $this->objectVersion = $objectVersion;
  }
  
  public function getObjectVersion()
  {
    return $this->objectVersion;
  }
}


class_alias(GdataDiffVersionResponse::class, 'Google_Service_YouTubeReporting_GdataDiffVersionResponse');
