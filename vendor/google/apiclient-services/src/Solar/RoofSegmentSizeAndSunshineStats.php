<?php


namespace Google\Service\Solar;

class RoofSegmentSizeAndSunshineStats extends \Google\Model
{
  
  public $azimuthDegrees;
  protected $boundingBoxType = LatLngBox::class;
  protected $boundingBoxDataType = '';
  protected $centerType = LatLng::class;
  protected $centerDataType = '';
  
  public $pitchDegrees;
  
  public $planeHeightAtCenterMeters;
  protected $statsType = SizeAndSunshineStats::class;
  protected $statsDataType = '';

  
  public function setAzimuthDegrees($azimuthDegrees)
  {
    $this->azimuthDegrees = $azimuthDegrees;
  }
  
  public function getAzimuthDegrees()
  {
    return $this->azimuthDegrees;
  }
  
  public function setBoundingBox(LatLngBox $boundingBox)
  {
    $this->boundingBox = $boundingBox;
  }
  
  public function getBoundingBox()
  {
    return $this->boundingBox;
  }
  
  public function setCenter(LatLng $center)
  {
    $this->center = $center;
  }
  
  public function getCenter()
  {
    return $this->center;
  }
  
  public function setPitchDegrees($pitchDegrees)
  {
    $this->pitchDegrees = $pitchDegrees;
  }
  
  public function getPitchDegrees()
  {
    return $this->pitchDegrees;
  }
  
  public function setPlaneHeightAtCenterMeters($planeHeightAtCenterMeters)
  {
    $this->planeHeightAtCenterMeters = $planeHeightAtCenterMeters;
  }
  
  public function getPlaneHeightAtCenterMeters()
  {
    return $this->planeHeightAtCenterMeters;
  }
  
  public function setStats(SizeAndSunshineStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
}


class_alias(RoofSegmentSizeAndSunshineStats::class, 'Google_Service_Solar_RoofSegmentSizeAndSunshineStats');
