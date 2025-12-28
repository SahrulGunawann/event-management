<?php


namespace Google\Service\Walletobjects;

class TicketRestrictions extends \Google\Model
{
  protected $otherRestrictionsType = LocalizedString::class;
  protected $otherRestrictionsDataType = '';
  protected $routeRestrictionsType = LocalizedString::class;
  protected $routeRestrictionsDataType = '';
  protected $routeRestrictionsDetailsType = LocalizedString::class;
  protected $routeRestrictionsDetailsDataType = '';
  protected $timeRestrictionsType = LocalizedString::class;
  protected $timeRestrictionsDataType = '';

  
  public function setOtherRestrictions(LocalizedString $otherRestrictions)
  {
    $this->otherRestrictions = $otherRestrictions;
  }
  
  public function getOtherRestrictions()
  {
    return $this->otherRestrictions;
  }
  
  public function setRouteRestrictions(LocalizedString $routeRestrictions)
  {
    $this->routeRestrictions = $routeRestrictions;
  }
  
  public function getRouteRestrictions()
  {
    return $this->routeRestrictions;
  }
  
  public function setRouteRestrictionsDetails(LocalizedString $routeRestrictionsDetails)
  {
    $this->routeRestrictionsDetails = $routeRestrictionsDetails;
  }
  
  public function getRouteRestrictionsDetails()
  {
    return $this->routeRestrictionsDetails;
  }
  
  public function setTimeRestrictions(LocalizedString $timeRestrictions)
  {
    $this->timeRestrictions = $timeRestrictions;
  }
  
  public function getTimeRestrictions()
  {
    return $this->timeRestrictions;
  }
}


class_alias(TicketRestrictions::class, 'Google_Service_Walletobjects_TicketRestrictions');
