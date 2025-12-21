<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1CatalogItemLevelConfig extends \Google\Model
{
  
  public const EVENT_ITEM_LEVEL_CATALOG_ITEM_LEVEL_UNSPECIFIED = 'CATALOG_ITEM_LEVEL_UNSPECIFIED';
  
  public const EVENT_ITEM_LEVEL_VARIANT = 'VARIANT';
  
  public const EVENT_ITEM_LEVEL_MASTER = 'MASTER';
  
  public const PREDICT_ITEM_LEVEL_CATALOG_ITEM_LEVEL_UNSPECIFIED = 'CATALOG_ITEM_LEVEL_UNSPECIFIED';
  
  public const PREDICT_ITEM_LEVEL_VARIANT = 'VARIANT';
  
  public const PREDICT_ITEM_LEVEL_MASTER = 'MASTER';
  
  public $eventItemLevel;
  
  public $predictItemLevel;

  
  public function setEventItemLevel($eventItemLevel)
  {
    $this->eventItemLevel = $eventItemLevel;
  }
  
  public function getEventItemLevel()
  {
    return $this->eventItemLevel;
  }
  
  public function setPredictItemLevel($predictItemLevel)
  {
    $this->predictItemLevel = $predictItemLevel;
  }
  
  public function getPredictItemLevel()
  {
    return $this->predictItemLevel;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1CatalogItemLevelConfig::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1CatalogItemLevelConfig');
