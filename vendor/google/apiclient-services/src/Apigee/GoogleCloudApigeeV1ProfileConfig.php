<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ProfileConfig extends \Google\Collection
{
  protected $collection_key = 'categories';
  protected $categoriesType = GoogleCloudApigeeV1ProfileConfigCategory::class;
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


class_alias(GoogleCloudApigeeV1ProfileConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ProfileConfig');
