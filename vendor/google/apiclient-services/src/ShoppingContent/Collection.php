<?php


namespace Google\Service\ShoppingContent;

class Collection extends \Google\Collection
{
  protected $collection_key = 'imageLink';
  
  public $customLabel0;
  
  public $customLabel1;
  
  public $customLabel2;
  
  public $customLabel3;
  
  public $customLabel4;
  protected $featuredProductType = CollectionFeaturedProduct::class;
  protected $featuredProductDataType = 'array';
  
  public $headline;
  
  public $id;
  
  public $imageLink;
  
  public $language;
  
  public $link;
  
  public $mobileLink;
  
  public $productCountry;

  
  public function setCustomLabel0($customLabel0)
  {
    $this->customLabel0 = $customLabel0;
  }
  
  public function getCustomLabel0()
  {
    return $this->customLabel0;
  }
  
  public function setCustomLabel1($customLabel1)
  {
    $this->customLabel1 = $customLabel1;
  }
  
  public function getCustomLabel1()
  {
    return $this->customLabel1;
  }
  
  public function setCustomLabel2($customLabel2)
  {
    $this->customLabel2 = $customLabel2;
  }
  
  public function getCustomLabel2()
  {
    return $this->customLabel2;
  }
  
  public function setCustomLabel3($customLabel3)
  {
    $this->customLabel3 = $customLabel3;
  }
  
  public function getCustomLabel3()
  {
    return $this->customLabel3;
  }
  
  public function setCustomLabel4($customLabel4)
  {
    $this->customLabel4 = $customLabel4;
  }
  
  public function getCustomLabel4()
  {
    return $this->customLabel4;
  }
  
  public function setFeaturedProduct($featuredProduct)
  {
    $this->featuredProduct = $featuredProduct;
  }
  
  public function getFeaturedProduct()
  {
    return $this->featuredProduct;
  }
  
  public function setHeadline($headline)
  {
    $this->headline = $headline;
  }
  
  public function getHeadline()
  {
    return $this->headline;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImageLink($imageLink)
  {
    $this->imageLink = $imageLink;
  }
  
  public function getImageLink()
  {
    return $this->imageLink;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setMobileLink($mobileLink)
  {
    $this->mobileLink = $mobileLink;
  }
  
  public function getMobileLink()
  {
    return $this->mobileLink;
  }
  
  public function setProductCountry($productCountry)
  {
    $this->productCountry = $productCountry;
  }
  
  public function getProductCountry()
  {
    return $this->productCountry;
  }
}


class_alias(Collection::class, 'Google_Service_ShoppingContent_Collection');
