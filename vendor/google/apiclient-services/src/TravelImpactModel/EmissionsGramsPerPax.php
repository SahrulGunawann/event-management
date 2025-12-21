<?php


namespace Google\Service\TravelImpactModel;

class EmissionsGramsPerPax extends \Google\Model
{
  
  public $business;
  
  public $economy;
  
  public $first;
  
  public $premiumEconomy;

  
  public function setBusiness($business)
  {
    $this->business = $business;
  }
  
  public function getBusiness()
  {
    return $this->business;
  }
  
  public function setEconomy($economy)
  {
    $this->economy = $economy;
  }
  
  public function getEconomy()
  {
    return $this->economy;
  }
  
  public function setFirst($first)
  {
    $this->first = $first;
  }
  
  public function getFirst()
  {
    return $this->first;
  }
  
  public function setPremiumEconomy($premiumEconomy)
  {
    $this->premiumEconomy = $premiumEconomy;
  }
  
  public function getPremiumEconomy()
  {
    return $this->premiumEconomy;
  }
}


class_alias(EmissionsGramsPerPax::class, 'Google_Service_TravelImpactModel_EmissionsGramsPerPax');
