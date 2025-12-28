<?php


namespace Google\Service\Networkconnectivity;

class RoutingVPC extends \Google\Model
{
  
  public $requiredForNewSiteToSiteDataTransferSpokes;
  
  public $uri;

  
  public function setRequiredForNewSiteToSiteDataTransferSpokes($requiredForNewSiteToSiteDataTransferSpokes)
  {
    $this->requiredForNewSiteToSiteDataTransferSpokes = $requiredForNewSiteToSiteDataTransferSpokes;
  }
  
  public function getRequiredForNewSiteToSiteDataTransferSpokes()
  {
    return $this->requiredForNewSiteToSiteDataTransferSpokes;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(RoutingVPC::class, 'Google_Service_Networkconnectivity_RoutingVPC');
