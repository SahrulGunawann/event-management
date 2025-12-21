<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1CatalogInlineSource extends \Google\Collection
{
  protected $collection_key = 'catalogItems';
  protected $catalogItemsType = GoogleCloudRecommendationengineV1beta1CatalogItem::class;
  protected $catalogItemsDataType = 'array';

  
  public function setCatalogItems($catalogItems)
  {
    $this->catalogItems = $catalogItems;
  }
  
  public function getCatalogItems()
  {
    return $this->catalogItems;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1CatalogInlineSource::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1CatalogInlineSource');
