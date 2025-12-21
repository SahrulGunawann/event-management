<?php


namespace Google\Service\Solar;

class BuildingInsights extends \Google\Model
{
  
  public const IMAGERY_QUALITY_IMAGERY_QUALITY_UNSPECIFIED = 'IMAGERY_QUALITY_UNSPECIFIED';
  
  public const IMAGERY_QUALITY_HIGH = 'HIGH';
  
  public const IMAGERY_QUALITY_MEDIUM = 'MEDIUM';
  
  public const IMAGERY_QUALITY_LOW = 'LOW';
  
  public const IMAGERY_QUALITY_BASE = 'BASE';
  
  public $administrativeArea;
  protected $boundingBoxType = LatLngBox::class;
  protected $boundingBoxDataType = '';
  protected $centerType = LatLng::class;
  protected $centerDataType = '';
  protected $imageryDateType = Date::class;
  protected $imageryDateDataType = '';
  protected $imageryProcessedDateType = Date::class;
  protected $imageryProcessedDateDataType = '';
  
  public $imageryQuality;
  
  public $name;
  
  public $postalCode;
  
  public $regionCode;
  protected $solarPotentialType = SolarPotential::class;
  protected $solarPotentialDataType = '';
  
  public $statisticalArea;

  
  public function setAdministrativeArea($administrativeArea)
  {
    $this->administrativeArea = $administrativeArea;
  }
  
  public function getAdministrativeArea()
  {
    return $this->administrativeArea;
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
  
  public function setImageryDate(Date $imageryDate)
  {
    $this->imageryDate = $imageryDate;
  }
  
  public function getImageryDate()
  {
    return $this->imageryDate;
  }
  
  public function setImageryProcessedDate(Date $imageryProcessedDate)
  {
    $this->imageryProcessedDate = $imageryProcessedDate;
  }
  
  public function getImageryProcessedDate()
  {
    return $this->imageryProcessedDate;
  }
  
  public function setImageryQuality($imageryQuality)
  {
    $this->imageryQuality = $imageryQuality;
  }
  
  public function getImageryQuality()
  {
    return $this->imageryQuality;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setSolarPotential(SolarPotential $solarPotential)
  {
    $this->solarPotential = $solarPotential;
  }
  
  public function getSolarPotential()
  {
    return $this->solarPotential;
  }
  
  public function setStatisticalArea($statisticalArea)
  {
    $this->statisticalArea = $statisticalArea;
  }
  
  public function getStatisticalArea()
  {
    return $this->statisticalArea;
  }
}


class_alias(BuildingInsights::class, 'Google_Service_Solar_BuildingInsights');
