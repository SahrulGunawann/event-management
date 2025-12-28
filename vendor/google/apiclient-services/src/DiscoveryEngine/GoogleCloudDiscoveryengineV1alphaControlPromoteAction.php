<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaControlPromoteAction extends \Google\Model
{
  
  public $dataStore;
  protected $searchLinkPromotionType = GoogleCloudDiscoveryengineV1alphaSearchLinkPromotion::class;
  protected $searchLinkPromotionDataType = '';

  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setSearchLinkPromotion(GoogleCloudDiscoveryengineV1alphaSearchLinkPromotion $searchLinkPromotion)
  {
    $this->searchLinkPromotion = $searchLinkPromotion;
  }
  
  public function getSearchLinkPromotion()
  {
    return $this->searchLinkPromotion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaControlPromoteAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaControlPromoteAction');
