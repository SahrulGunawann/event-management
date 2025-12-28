<?php


namespace Google\Service\Solar;

class RoofSegmentSummary extends \Google\Model
{
  
  public $azimuthDegrees;
  
  public $panelsCount;
  
  public $pitchDegrees;
  
  public $segmentIndex;
  
  public $yearlyEnergyDcKwh;

  
  public function setAzimuthDegrees($azimuthDegrees)
  {
    $this->azimuthDegrees = $azimuthDegrees;
  }
  
  public function getAzimuthDegrees()
  {
    return $this->azimuthDegrees;
  }
  
  public function setPanelsCount($panelsCount)
  {
    $this->panelsCount = $panelsCount;
  }
  
  public function getPanelsCount()
  {
    return $this->panelsCount;
  }
  
  public function setPitchDegrees($pitchDegrees)
  {
    $this->pitchDegrees = $pitchDegrees;
  }
  
  public function getPitchDegrees()
  {
    return $this->pitchDegrees;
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


class_alias(RoofSegmentSummary::class, 'Google_Service_Solar_RoofSegmentSummary');
