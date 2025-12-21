<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ControlPromoteAction extends \Google\Model
{
  
  public $dataStore;
  protected $searchLinkPromotionType = GoogleCloudDiscoveryengineV1SearchLinkPromotion::class;
  protected $searchLinkPromotionDataType = '';

  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setSearchLinkPromotion(GoogleCloudDiscoveryengineV1SearchLinkPromotion $searchLinkPromotion)
  {
    $this->searchLinkPromotion = $searchLinkPromotion;
  }
  
  public function getSearchLinkPromotion()
  {
    return $this->searchLinkPromotion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ControlPromoteAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ControlPromoteAction');
