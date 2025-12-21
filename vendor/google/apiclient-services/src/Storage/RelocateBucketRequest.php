<?php


namespace Google\Service\Storage;

class RelocateBucketRequest extends \Google\Model
{
  protected $destinationCustomPlacementConfigType = RelocateBucketRequestDestinationCustomPlacementConfig::class;
  protected $destinationCustomPlacementConfigDataType = '';
  
  public $destinationLocation;
  
  public $validateOnly;

  
  public function setDestinationCustomPlacementConfig(RelocateBucketRequestDestinationCustomPlacementConfig $destinationCustomPlacementConfig)
  {
    $this->destinationCustomPlacementConfig = $destinationCustomPlacementConfig;
  }
  
  public function getDestinationCustomPlacementConfig()
  {
    return $this->destinationCustomPlacementConfig;
  }
  
  public function setDestinationLocation($destinationLocation)
  {
    $this->destinationLocation = $destinationLocation;
  }
  
  public function getDestinationLocation()
  {
    return $this->destinationLocation;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(RelocateBucketRequest::class, 'Google_Service_Storage_RelocateBucketRequest');
