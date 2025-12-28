<?php


namespace Google\Service\Vision;

class ProductSearchParams extends \Google\Collection
{
  protected $collection_key = 'productCategories';
  protected $boundingPolyType = BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $filter;
  
  public $productCategories;
  
  public $productSet;

  
  public function setBoundingPoly(BoundingPoly $boundingPoly)
  {
    $this->boundingPoly = $boundingPoly;
  }
  
  public function getBoundingPoly()
  {
    return $this->boundingPoly;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setProductCategories($productCategories)
  {
    $this->productCategories = $productCategories;
  }
  
  public function getProductCategories()
  {
    return $this->productCategories;
  }
  
  public function setProductSet($productSet)
  {
    $this->productSet = $productSet;
  }
  
  public function getProductSet()
  {
    return $this->productSet;
  }
}


class_alias(ProductSearchParams::class, 'Google_Service_Vision_ProductSearchParams');
