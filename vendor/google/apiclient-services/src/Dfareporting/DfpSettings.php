<?php


namespace Google\Service\Dfareporting;

class DfpSettings extends \Google\Model
{
  
  public $dfpNetworkCode;
  
  public $dfpNetworkName;
  
  public $programmaticPlacementAccepted;
  
  public $pubPaidPlacementAccepted;
  
  public $publisherPortalOnly;

  
  public function setDfpNetworkCode($dfpNetworkCode)
  {
    $this->dfpNetworkCode = $dfpNetworkCode;
  }
  
  public function getDfpNetworkCode()
  {
    return $this->dfpNetworkCode;
  }
  
  public function setDfpNetworkName($dfpNetworkName)
  {
    $this->dfpNetworkName = $dfpNetworkName;
  }
  
  public function getDfpNetworkName()
  {
    return $this->dfpNetworkName;
  }
  
  public function setProgrammaticPlacementAccepted($programmaticPlacementAccepted)
  {
    $this->programmaticPlacementAccepted = $programmaticPlacementAccepted;
  }
  
  public function getProgrammaticPlacementAccepted()
  {
    return $this->programmaticPlacementAccepted;
  }
  
  public function setPubPaidPlacementAccepted($pubPaidPlacementAccepted)
  {
    $this->pubPaidPlacementAccepted = $pubPaidPlacementAccepted;
  }
  
  public function getPubPaidPlacementAccepted()
  {
    return $this->pubPaidPlacementAccepted;
  }
  
  public function setPublisherPortalOnly($publisherPortalOnly)
  {
    $this->publisherPortalOnly = $publisherPortalOnly;
  }
  
  public function getPublisherPortalOnly()
  {
    return $this->publisherPortalOnly;
  }
}


class_alias(DfpSettings::class, 'Google_Service_Dfareporting_DfpSettings');
