<?php


namespace Google\Service\CloudSupport;

class DiffDownloadResponse extends \Google\Model
{
  protected $objectLocationType = CompositeMedia::class;
  protected $objectLocationDataType = '';

  
  public function setObjectLocation(CompositeMedia $objectLocation)
  {
    $this->objectLocation = $objectLocation;
  }
  
  public function getObjectLocation()
  {
    return $this->objectLocation;
  }
}


class_alias(DiffDownloadResponse::class, 'Google_Service_CloudSupport_DiffDownloadResponse');
