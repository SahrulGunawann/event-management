<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaControlPromoteAction extends \Google\Model
{
  
  public $dataStore;
  protected $searchLinkPromotionType = GoogleCloudDiscoveryengineV1betaSearchLinkPromotion::class;
  protected $searchLinkPromotionDataType = '';

  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setSearchLinkPromotion(GoogleCloudDiscoveryengineV1betaSearchLinkPromotion $searchLinkPromotion)
  {
    $this->searchLinkPromotion = $searchLinkPromotion;
  }
  
  public function getSearchLinkPromotion()
  {
    return $this->searchLinkPromotion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaControlPromoteAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaControlPromoteAction');
