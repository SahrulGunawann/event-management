<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListGlossaryCategoriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $categoriesType = GoogleCloudDataplexV1GlossaryCategory::class;
  protected $categoriesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListGlossaryCategoriesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListGlossaryCategoriesResponse');
