<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1Product extends \Google\Collection
{
  protected $collection_key = 'productLabels';
  
  public $description;
  
  public $displayName;
  
  public $name;
  
  public $productCategory;
  protected $productLabelsType = GoogleCloudVisionV1p2beta1ProductKeyValue::class;
  protected $productLabelsDataType = 'array';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProductCategory($productCategory)
  {
    $this->productCategory = $productCategory;
  }
  
  public function getProductCategory()
  {
    return $this->productCategory;
  }
  
  public function setProductLabels($productLabels)
  {
    $this->productLabels = $productLabels;
  }
  
  public function getProductLabels()
  {
    return $this->productLabels;
  }
}


class_alias(GoogleCloudVisionV1p2beta1Product::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1Product');
