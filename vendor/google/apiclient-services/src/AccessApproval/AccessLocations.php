<?php


namespace Google\Service\AccessApproval;

class AccessLocations extends \Google\Model
{
  
  public $principalOfficeCountry;
  
  public $principalPhysicalLocationCountry;

  
  public function setPrincipalOfficeCountry($principalOfficeCountry)
  {
    $this->principalOfficeCountry = $principalOfficeCountry;
  }
  
  public function getPrincipalOfficeCountry()
  {
    return $this->principalOfficeCountry;
  }
  
  public function setPrincipalPhysicalLocationCountry($principalPhysicalLocationCountry)
  {
    $this->principalPhysicalLocationCountry = $principalPhysicalLocationCountry;
  }
  
  public function getPrincipalPhysicalLocationCountry()
  {
    return $this->principalPhysicalLocationCountry;
  }
}


class_alias(AccessLocations::class, 'Google_Service_AccessApproval_AccessLocations');
