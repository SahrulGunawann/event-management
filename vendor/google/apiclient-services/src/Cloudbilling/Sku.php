<?php


namespace Google\Service\Cloudbilling;

class Sku extends \Google\Collection
{
  protected $collection_key = 'serviceRegions';
  protected $categoryType = Category::class;
  protected $categoryDataType = '';
  
  public $description;
  protected $geoTaxonomyType = GeoTaxonomy::class;
  protected $geoTaxonomyDataType = '';
  
  public $name;
  protected $pricingInfoType = PricingInfo::class;
  protected $pricingInfoDataType = 'array';
  
  public $serviceProviderName;
  
  public $serviceRegions;
  
  public $skuId;

  
  public function setCategory(Category $category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGeoTaxonomy(GeoTaxonomy $geoTaxonomy)
  {
    $this->geoTaxonomy = $geoTaxonomy;
  }
  
  public function getGeoTaxonomy()
  {
    return $this->geoTaxonomy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPricingInfo($pricingInfo)
  {
    $this->pricingInfo = $pricingInfo;
  }
  
  public function getPricingInfo()
  {
    return $this->pricingInfo;
  }
  
  public function setServiceProviderName($serviceProviderName)
  {
    $this->serviceProviderName = $serviceProviderName;
  }
  
  public function getServiceProviderName()
  {
    return $this->serviceProviderName;
  }
  
  public function setServiceRegions($serviceRegions)
  {
    $this->serviceRegions = $serviceRegions;
  }
  
  public function getServiceRegions()
  {
    return $this->serviceRegions;
  }
  
  public function setSkuId($skuId)
  {
    $this->skuId = $skuId;
  }
  
  public function getSkuId()
  {
    return $this->skuId;
  }
}


class_alias(Sku::class, 'Google_Service_Cloudbilling_Sku');
