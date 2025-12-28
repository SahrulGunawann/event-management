<?php


namespace Google\Service\AndroidPublisher;

class Subscription extends \Google\Collection
{
  protected $collection_key = 'listings';
  
  public $archived;
  protected $basePlansType = BasePlan::class;
  protected $basePlansDataType = 'array';
  protected $listingsType = SubscriptionListing::class;
  protected $listingsDataType = 'array';
  
  public $packageName;
  
  public $productId;
  protected $restrictedPaymentCountriesType = RestrictedPaymentCountries::class;
  protected $restrictedPaymentCountriesDataType = '';
  protected $taxAndComplianceSettingsType = SubscriptionTaxAndComplianceSettings::class;
  protected $taxAndComplianceSettingsDataType = '';

  
  public function setArchived($archived)
  {
    $this->archived = $archived;
  }
  
  public function getArchived()
  {
    return $this->archived;
  }
  
  public function setBasePlans($basePlans)
  {
    $this->basePlans = $basePlans;
  }
  
  public function getBasePlans()
  {
    return $this->basePlans;
  }
  
  public function setListings($listings)
  {
    $this->listings = $listings;
  }
  
  public function getListings()
  {
    return $this->listings;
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
  
  public function setRestrictedPaymentCountries(RestrictedPaymentCountries $restrictedPaymentCountries)
  {
    $this->restrictedPaymentCountries = $restrictedPaymentCountries;
  }
  
  public function getRestrictedPaymentCountries()
  {
    return $this->restrictedPaymentCountries;
  }
  
  public function setTaxAndComplianceSettings(SubscriptionTaxAndComplianceSettings $taxAndComplianceSettings)
  {
    $this->taxAndComplianceSettings = $taxAndComplianceSettings;
  }
  
  public function getTaxAndComplianceSettings()
  {
    return $this->taxAndComplianceSettings;
  }
}


class_alias(Subscription::class, 'Google_Service_AndroidPublisher_Subscription');
