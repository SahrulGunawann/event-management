<?php


namespace Google\Service\Solar;

class SolarPanel extends \Google\Model
{
  
  public const ORIENTATION_SOLAR_PANEL_ORIENTATION_UNSPECIFIED = 'SOLAR_PANEL_ORIENTATION_UNSPECIFIED';
  
  public const ORIENTATION_LANDSCAPE = 'LANDSCAPE';
  
  public const ORIENTATION_PORTRAIT = 'PORTRAIT';
  protected $centerType = LatLng::class;
  protected $centerDataType = '';
  
  public $orientation;
  
  public $segmentIndex;
  
  public $yearlyEnergyDcKwh;

  
  public function setCenter(LatLng $center)
  {
    $this->center = $center;
  }
  
  public function getCenter()
  {
    return $this->center;
  }
  
  public function setOrientation($orientation)
  {
    $this->orientation = $orientation;
  }
  
  public function getOrientation()
  {
    return $this->orientation;
  }
  
  public function setSegmentIndex($segmentIndex)
  {
    $this->segmentIndex = $segmentIndex;
  }
  
  public function getSegmentIndex()
  {
    return $this->segmentIndex;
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


class_alias(SolarPanel::class, 'Google_Service_Solar_SolarPanel');
