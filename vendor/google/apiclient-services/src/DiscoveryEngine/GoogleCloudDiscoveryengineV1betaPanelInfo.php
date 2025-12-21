<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaPanelInfo extends \Google\Model
{
  
  public $displayName;
  
  public $panelId;
  
  public $panelPosition;
  
  public $totalPanels;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPanelId($panelId)
  {
    $this->panelId = $panelId;
  }
  
  public function getPanelId()
  {
    return $this->panelId;
  }
  
  public function setPanelPosition($panelPosition)
  {
    $this->panelPosition = $panelPosition;
  }
  
  public function getPanelPosition()
  {
    return $this->panelPosition;
  }
  
  public function setTotalPanels($totalPanels)
  {
    $this->totalPanels = $totalPanels;
  }
  
  public function getTotalPanels()
  {
    return $this->totalPanels;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaPanelInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaPanelInfo');
