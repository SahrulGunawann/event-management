<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Categories extends \Google\Collection
{
  protected $collection_key = 'additionalCategories';
  protected $additionalCategoriesType = Category::class;
  protected $additionalCategoriesDataType = 'array';
  protected $primaryCategoryType = Category::class;
  protected $primaryCategoryDataType = '';

  
  public function setAdditionalCategories($additionalCategories)
  {
    $this->additionalCategories = $additionalCategories;
  }
  
  public function getAdditionalCategories()
  {
    return $this->additionalCategories;
  }
  
  public function setPrimaryCategory(Category $primaryCategory)
  {
    $this->primaryCategory = $primaryCategory;
  }
  
  public function getPrimaryCategory()
  {
    return $this->primaryCategory;
  }
}


class_alias(Categories::class, 'Google_Service_MyBusinessBusinessInformation_Categories');
