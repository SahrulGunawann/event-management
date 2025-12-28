<?php


namespace Google\Service\Dfareporting;

class PlacementAssignment extends \Google\Model
{
  
  public $active;
  
  public $placementId;
  protected $placementIdDimensionValueType = DimensionValue::class;
  protected $placementIdDimensionValueDataType = '';
  
  public $sslRequired;

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setPlacementId($placementId)
  {
    $this->placementId = $placementId;
  }
  
  public function getPlacementId()
  {
    return $this->placementId;
  }
  
  public function setPlacementIdDimensionValue(DimensionValue $placementIdDimensionValue)
  {
    $this->placementIdDimensionValue = $placementIdDimensionValue;
  }
  
  public function getPlacementIdDimensionValue()
  {
    return $this->placementIdDimensionValue;
  }
  
  public function setSslRequired($sslRequired)
  {
    $this->sslRequired = $sslRequired;
  }
  
  public function getSslRequired()
  {
    return $this->sslRequired;
  }
}


class_alias(PlacementAssignment::class, 'Google_Service_Dfareporting_PlacementAssignment');
