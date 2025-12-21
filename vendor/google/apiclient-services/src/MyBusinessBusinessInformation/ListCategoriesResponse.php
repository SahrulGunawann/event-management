<?php


namespace Google\Service\MyBusinessBusinessInformation;

class ListCategoriesResponse extends \Google\Collection
{
  protected $collection_key = 'categories';
  protected $categoriesType = Category::class;
  protected $categoriesDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListCategoriesResponse::class, 'Google_Service_MyBusinessBusinessInformation_ListCategoriesResponse');
