<?php


namespace Google\Service\MyBusinessBusinessInformation;

class RelevantLocation extends \Google\Model
{
  
  public const RELATION_TYPE_RELATION_TYPE_UNSPECIFIED = 'RELATION_TYPE_UNSPECIFIED';
  
  public const RELATION_TYPE_DEPARTMENT_OF = 'DEPARTMENT_OF';
  
  public const RELATION_TYPE_INDEPENDENT_ESTABLISHMENT_IN = 'INDEPENDENT_ESTABLISHMENT_IN';
  
  public $placeId;
  
  public $relationType;

  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setRelationType($relationType)
  {
    $this->relationType = $relationType;
  }
  
  public function getRelationType()
  {
    return $this->relationType;
  }
}


class_alias(RelevantLocation::class, 'Google_Service_MyBusinessBusinessInformation_RelevantLocation');
