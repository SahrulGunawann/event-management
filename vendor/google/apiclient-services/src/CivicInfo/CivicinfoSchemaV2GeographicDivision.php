<?php


namespace Google\Service\CivicInfo;

class CivicinfoSchemaV2GeographicDivision extends \Google\Collection
{
  protected $collection_key = 'officeIndices';
  
  public $alsoKnownAs;
  
  public $name;
  
  public $officeIndices;

  
  public function setAlsoKnownAs($alsoKnownAs)
  {
    $this->alsoKnownAs = $alsoKnownAs;
  }
  
  public function getAlsoKnownAs()
  {
    return $this->alsoKnownAs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOfficeIndices($officeIndices)
  {
    $this->officeIndices = $officeIndices;
  }
  
  public function getOfficeIndices()
  {
    return $this->officeIndices;
  }
}


class_alias(CivicinfoSchemaV2GeographicDivision::class, 'Google_Service_CivicInfo_CivicinfoSchemaV2GeographicDivision');
