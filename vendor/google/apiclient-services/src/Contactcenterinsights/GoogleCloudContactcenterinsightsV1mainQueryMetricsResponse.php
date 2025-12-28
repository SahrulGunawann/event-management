<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainQueryMetricsResponse extends \Google\Collection
{
  protected $collection_key = 'slices';
  
  public $location;
  protected $macroAverageSliceType = GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSlice::class;
  protected $macroAverageSliceDataType = '';
  protected $slicesType = GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSlice::class;
  protected $slicesDataType = 'array';
  
  public $updateTime;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMacroAverageSlice(GoogleCloudContactcenterinsightsV1mainQueryMetricsResponseSlice $macroAverageSlice)
  {
    $this->macroAverageSlice = $macroAverageSlice;
  }
  
  public function getMacroAverageSlice()
  {
    return $this->macroAverageSlice;
  }
  
  public function setSlices($slices)
  {
    $this->slices = $slices;
  }
  
  public function getSlices()
  {
    return $this->slices;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainQueryMetricsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainQueryMetricsResponse');
