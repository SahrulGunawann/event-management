<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ListCatalogItemsResponse extends \Google\Collection
{
  protected $collection_key = 'catalogItems';
  protected $catalogItemsType = GoogleCloudRecommendationengineV1beta1CatalogItem::class;
  protected $catalogItemsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCatalogItems($catalogItems)
  {
    $this->catalogItems = $catalogItems;
  }
  
  public function getCatalogItems()
  {
    return $this->catalogItems;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ListCatalogItemsResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ListCatalogItemsResponse');
