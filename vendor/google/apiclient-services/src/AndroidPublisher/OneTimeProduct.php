<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProduct extends \Google\Collection
{
  protected $collection_key = 'purchaseOptions';
  protected $listingsType = OneTimeProductListing::class;
  protected $listingsDataType = 'array';
  protected $offerTagsType = OfferTag::class;
  protected $offerTagsDataType = 'array';
  
  public $packageName;
  
  public $productId;
  protected $purchaseOptionsType = OneTimeProductPurchaseOption::class;
  protected $purchaseOptionsDataType = 'array';
  protected $regionsVersionType = RegionsVersion::class;
  protected $regionsVersionDataType = '';
  protected $restrictedPaymentCountriesType = RestrictedPaymentCountries::class;
  protected $restrictedPaymentCountriesDataType = '';
  protected $taxAndComplianceSettingsType = OneTimeProductTaxAndComplianceSettings::class;
  protected $taxAndComplianceSettingsDataType = '';

  
  public function setListings($listings)
  {
    $this->listings = $listings;
  }
  
  public function getListings()
  {
    return $this->listings;
  }
  
  public function setOfferTags($offerTags)
  {
    $this->offerTags = $offerTags;
  }
  
  public function getOfferTags()
  {
    return $this->offerTags;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setPurchaseOptions($purchaseOptions)
  {
    $this->purchaseOptions = $purchaseOptions;
  }
  
  public function getPurchaseOptions()
  {
    return $this->purchaseOptions;
  }
  
  public function setRegionsVersion(RegionsVersion $regionsVersion)
  {
    $this->regionsVersion = $regionsVersion;
  }
  
  public function getRegionsVersion()
  {
    return $this->regionsVersion;
  }
  
  public function setRestrictedPaymentCountries(RestrictedPaymentCountries $restrictedPaymentCountries)
  {
    $this->restrictedPaymentCountries = $restrictedPaymentCountries;
  }
  
  public function getRestrictedPaymentCountries()
  {
    return $this->restrictedPaymentCountries;
  }
  
  public function setTaxAndComplianceSettings(OneTimeProductTaxAndComplianceSettings $taxAndComplianceSettings)
  {
    $this->taxAndComplianceSettings = $taxAndComplianceSettings;
  }
  
  public function getTaxAndComplianceSettings()
  {
    return $this->taxAndComplianceSettings;
  }
}


class_alias(OneTimeProduct::class, 'Google_Service_AndroidPublisher_OneTimeProduct');
