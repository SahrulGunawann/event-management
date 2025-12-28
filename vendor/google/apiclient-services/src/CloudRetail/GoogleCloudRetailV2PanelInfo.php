<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2PanelInfo extends \Google\Collection
{
  protected $collection_key = 'productDetails';
  
  public $attributionToken;
  
  public $displayName;
  
  public $panelId;
  
  public $panelPosition;
  protected $productDetailsType = GoogleCloudRetailV2ProductDetail::class;
  protected $productDetailsDataType = 'array';
  
  public $totalPanels;

  
  public function setAttributionToken($attributionToken)
  {
    $this->attributionToken = $attributionToken;
  }
  
  public function getAttributionToken()
  {
    return $this->attributionToken;
  }
  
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
  
  public function setProductDetails($productDetails)
  {
    $this->productDetails = $productDetails;
  }
  
  public function getProductDetails()
  {
    return $this->productDetails;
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


class_alias(GoogleCloudRetailV2PanelInfo::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2PanelInfo');
