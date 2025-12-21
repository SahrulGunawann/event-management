<?php


namespace Google\Service\MyBusinessBusinessInformation;

class BatchGetCategoriesResponse extends \Google\Collection
{
  protected $collection_key = 'categories';
  protected $categoriesType = Category::class;
  protected $categoriesDataType = 'array';

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
}


class_alias(BatchGetCategoriesResponse::class, 'Google_Service_MyBusinessBusinessInformation_BatchGetCategoriesResponse');
