<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2MultiRegionSettings extends \Google\Collection
{
  protected $collection_key = 'regions';
  
  public $multiRegionId;
  
  public $regions;

  
  public function setMultiRegionId($multiRegionId)
  {
    $this->multiRegionId = $multiRegionId;
  }
  
  public function getMultiRegionId()
  {
    return $this->multiRegionId;
  }
  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(GoogleCloudRunV2MultiRegionSettings::class, 'Google_Service_CloudRun_GoogleCloudRunV2MultiRegionSettings');
