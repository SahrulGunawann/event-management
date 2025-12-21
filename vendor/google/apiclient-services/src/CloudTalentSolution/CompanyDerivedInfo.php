<?php


namespace Google\Service\CloudTalentSolution;

class CompanyDerivedInfo extends \Google\Model
{
  protected $headquartersLocationType = Location::class;
  protected $headquartersLocationDataType = '';

  
  public function setHeadquartersLocation(Location $headquartersLocation)
  {
    $this->headquartersLocation = $headquartersLocation;
  }
  
  public function getHeadquartersLocation()
  {
    return $this->headquartersLocation;
  }
}


class_alias(CompanyDerivedInfo::class, 'Google_Service_CloudTalentSolution_CompanyDerivedInfo');
