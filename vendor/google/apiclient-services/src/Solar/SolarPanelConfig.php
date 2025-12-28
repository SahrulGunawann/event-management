<?php


namespace Google\Service\Solar;

class SolarPanelConfig extends \Google\Collection
{
  protected $collection_key = 'roofSegmentSummaries';
  
  public $panelsCount;
  protected $roofSegmentSummariesType = RoofSegmentSummary::class;
  protected $roofSegmentSummariesDataType = 'array';
  
  public $yearlyEnergyDcKwh;

  
  public function setPanelsCount($panelsCount)
  {
    $this->panelsCount = $panelsCount;
  }
  
  public function getPanelsCount()
  {
    return $this->panelsCount;
  }
  
  public function setRoofSegmentSummaries($roofSegmentSummaries)
  {
    $this->roofSegmentSummaries = $roofSegmentSummaries;
  }
  
  public function getRoofSegmentSummaries()
  {
    return $this->roofSegmentSummaries;
  }
  
  public function setYearlyEnergyDcKwh($yearlyEnergyDcKwh)
  {
    $this->yearlyEnergyDcKwh = $yearlyEnergyDcKwh;
  }
  
  public function getYearlyEnergyDcKwh()
  {
    return $this->yearlyEnergyDcKwh;
  }
}


class_alias(SolarPanelConfig::class, 'Google_Service_Solar_SolarPanelConfig');
