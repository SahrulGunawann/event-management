<?php


namespace Google\Service\YouTubeReporting;

class GdataDiffDownloadResponse extends \Google\Model
{
  protected $objectLocationType = GdataCompositeMedia::class;
  protected $objectLocationDataType = '';

  
  public function setObjectLocation(GdataCompositeMedia $objectLocation)
  {
    $this->objectLocation = $objectLocation;
  }
  
  public function getObjectLocation()
  {
    return $this->objectLocation;
  }
}


class_alias(GdataDiffDownloadResponse::class, 'Google_Service_YouTubeReporting_GdataDiffDownloadResponse');
