<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1CatalogItemCategoryHierarchy extends \Google\Collection
{
  protected $collection_key = 'categories';
  
  public $categories;

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1CatalogItemCategoryHierarchy::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1CatalogItemCategoryHierarchy');
