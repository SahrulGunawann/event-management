<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1PanelInfo extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $displayName;
  protected $documentsType = GoogleCloudDiscoveryengineV1DocumentInfo::class;
  protected $documentsDataType = 'array';
  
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
  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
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


class_alias(GoogleCloudDiscoveryengineV1PanelInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1PanelInfo');
