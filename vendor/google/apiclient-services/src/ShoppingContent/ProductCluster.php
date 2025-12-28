<?php


namespace Google\Service\ShoppingContent;

class ProductCluster extends \Google\Collection
{
  
  public const BRAND_INVENTORY_STATUS_INVENTORY_STATUS_UNSPECIFIED = 'INVENTORY_STATUS_UNSPECIFIED';
  
  public const BRAND_INVENTORY_STATUS_IN_STOCK = 'IN_STOCK';
  
  public const BRAND_INVENTORY_STATUS_OUT_OF_STOCK = 'OUT_OF_STOCK';
  
  public const BRAND_INVENTORY_STATUS_NOT_IN_INVENTORY = 'NOT_IN_INVENTORY';
  
  public const INVENTORY_STATUS_INVENTORY_STATUS_UNSPECIFIED = 'INVENTORY_STATUS_UNSPECIFIED';
  
  public const INVENTORY_STATUS_IN_STOCK = 'IN_STOCK';
  
  public const INVENTORY_STATUS_OUT_OF_STOCK = 'OUT_OF_STOCK';
  
  public const INVENTORY_STATUS_NOT_IN_INVENTORY = 'NOT_IN_INVENTORY';
  protected $collection_key = 'variantGtins';
  
  public $brand;
  
  public $brandInventoryStatus;
  
  public $categoryL1;
  
  public $categoryL2;
  
  public $categoryL3;
  
  public $categoryL4;
  
  public $categoryL5;
  
  public $inventoryStatus;
  
  public $title;
  
  public $variantGtins;

  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setBrandInventoryStatus($brandInventoryStatus)
  {
    $this->brandInventoryStatus = $brandInventoryStatus;
  }
  
  public function getBrandInventoryStatus()
  {
    return $this->brandInventoryStatus;
  }
  
  public function setCategoryL1($categoryL1)
  {
    $this->categoryL1 = $categoryL1;
  }
  
  public function getCategoryL1()
  {
    return $this->categoryL1;
  }
  
  public function setCategoryL2($categoryL2)
  {
    $this->categoryL2 = $categoryL2;
  }
  
  public function getCategoryL2()
  {
    return $this->categoryL2;
  }
  
  public function setCategoryL3($categoryL3)
  {
    $this->categoryL3 = $categoryL3;
  }
  
  public function getCategoryL3()
  {
    return $this->categoryL3;
  }
  
  public function setCategoryL4($categoryL4)
  {
    $this->categoryL4 = $categoryL4;
  }
  
  public function getCategoryL4()
  {
    return $this->categoryL4;
  }
  
  public function setCategoryL5($categoryL5)
  {
    $this->categoryL5 = $categoryL5;
  }
  
  public function getCategoryL5()
  {
    return $this->categoryL5;
  }
  
  public function setInventoryStatus($inventoryStatus)
  {
    $this->inventoryStatus = $inventoryStatus;
  }
  
  public function getInventoryStatus()
  {
    return $this->inventoryStatus;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVariantGtins($variantGtins)
  {
    $this->variantGtins = $variantGtins;
  }
  
  public function getVariantGtins()
  {
    return $this->variantGtins;
  }
}


class_alias(ProductCluster::class, 'Google_Service_ShoppingContent_ProductCluster');
