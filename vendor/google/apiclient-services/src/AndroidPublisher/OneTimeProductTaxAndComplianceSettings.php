<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductTaxAndComplianceSettings extends \Google\Collection
{
  protected $collection_key = 'regionalTaxConfigs';
  
  public $isTokenizedDigitalAsset;
  
  public $productTaxCategoryCode;
  protected $regionalTaxConfigsType = RegionalTaxConfig::class;
  protected $regionalTaxConfigsDataType = 'array';

  
  public function setIsTokenizedDigitalAsset($isTokenizedDigitalAsset)
  {
    $this->isTokenizedDigitalAsset = $isTokenizedDigitalAsset;
  }
  
  public function getIsTokenizedDigitalAsset()
  {
    return $this->isTokenizedDigitalAsset;
  }
  
  public function setProductTaxCategoryCode($productTaxCategoryCode)
  {
    $this->productTaxCategoryCode = $productTaxCategoryCode;
  }
  
  public function getProductTaxCategoryCode()
  {
    return $this->productTaxCategoryCode;
  }
  
  public function setRegionalTaxConfigs($regionalTaxConfigs)
  {
    $this->regionalTaxConfigs = $regionalTaxConfigs;
  }
  
  public function getRegionalTaxConfigs()
  {
    return $this->regionalTaxConfigs;
  }
}


class_alias(OneTimeProductTaxAndComplianceSettings::class, 'Google_Service_AndroidPublisher_OneTimeProductTaxAndComplianceSettings');
