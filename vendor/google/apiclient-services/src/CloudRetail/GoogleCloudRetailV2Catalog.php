<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Catalog extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  protected $productLevelConfigType = GoogleCloudRetailV2ProductLevelConfig::class;
  protected $productLevelConfigDataType = '';

  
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
  
  public function setProductLevelConfig(GoogleCloudRetailV2ProductLevelConfig $productLevelConfig)
  {
    $this->productLevelConfig = $productLevelConfig;
  }
  
  public function getProductLevelConfig()
  {
    return $this->productLevelConfig;
  }
}


class_alias(GoogleCloudRetailV2Catalog::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Catalog');
