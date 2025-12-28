<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ListCatalogsResponse extends \Google\Collection
{
  protected $collection_key = 'catalogs';
  protected $catalogsType = GoogleCloudRecommendationengineV1beta1Catalog::class;
  protected $catalogsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCatalogs($catalogs)
  {
    $this->catalogs = $catalogs;
  }
  
  public function getCatalogs()
  {
    return $this->catalogs;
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


class_alias(GoogleCloudRecommendationengineV1beta1ListCatalogsResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ListCatalogsResponse');
