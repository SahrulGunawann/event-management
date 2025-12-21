<?php


namespace Google\Service\AndroidPublisher;

class InAppProduct extends \Google\Model
{
  
  public const PURCHASE_TYPE_purchaseTypeUnspecified = 'purchaseTypeUnspecified';
  
  public const PURCHASE_TYPE_managedUser = 'managedUser';
  
  public const PURCHASE_TYPE_subscription = 'subscription';
  
  public const STATUS_statusUnspecified = 'statusUnspecified';
  
  public const STATUS_active = 'active';
  
  public const STATUS_inactive = 'inactive';
  
  public $defaultLanguage;
  protected $defaultPriceType = Price::class;
  protected $defaultPriceDataType = '';
  
  public $gracePeriod;
  protected $listingsType = InAppProductListing::class;
  protected $listingsDataType = 'map';
  protected $managedProductTaxesAndComplianceSettingsType = ManagedProductTaxAndComplianceSettings::class;
  protected $managedProductTaxesAndComplianceSettingsDataType = '';
  
  public $packageName;
  protected $pricesType = Price::class;
  protected $pricesDataType = 'map';
  
  public $purchaseType;
  
  public $sku;
  
  public $status;
  
  public $subscriptionPeriod;
  protected $subscriptionTaxesAndComplianceSettingsType = SubscriptionTaxAndComplianceSettings::class;
  protected $subscriptionTaxesAndComplianceSettingsDataType = '';
  
  public $trialPeriod;

  
  public function setDefaultLanguage($defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
  }
  
  public function setDefaultPrice(Price $defaultPrice)
  {
    $this->defaultPrice = $defaultPrice;
  }
  
  public function getDefaultPrice()
  {
    return $this->defaultPrice;
  }
  
  public function setGracePeriod($gracePeriod)
  {
    $this->gracePeriod = $gracePeriod;
  }
  
  public function getGracePeriod()
  {
    return $this->gracePeriod;
  }
  
  public function setListings($listings)
  {
    $this->listings = $listings;
  }
  
  public function getListings()
  {
    return $this->listings;
  }
  
  public function setManagedProductTaxesAndComplianceSettings(ManagedProductTaxAndComplianceSettings $managedProductTaxesAndComplianceSettings)
  {
    $this->managedProductTaxesAndComplianceSettings = $managedProductTaxesAndComplianceSettings;
  }
  
  public function getManagedProductTaxesAndComplianceSettings()
  {
    return $this->managedProductTaxesAndComplianceSettings;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setPrices($prices)
  {
    $this->prices = $prices;
  }
  
  public function getPrices()
  {
    return $this->prices;
  }
  
  public function setPurchaseType($purchaseType)
  {
    $this->purchaseType = $purchaseType;
  }
  
  public function getPurchaseType()
  {
    return $this->purchaseType;
  }
  
  public function setSku($sku)
  {
    $this->sku = $sku;
  }
  
  public function getSku()
  {
    return $this->sku;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubscriptionPeriod($subscriptionPeriod)
  {
    $this->subscriptionPeriod = $subscriptionPeriod;
  }
  
  public function getSubscriptionPeriod()
  {
    return $this->subscriptionPeriod;
  }
  
  public function setSubscriptionTaxesAndComplianceSettings(SubscriptionTaxAndComplianceSettings $subscriptionTaxesAndComplianceSettings)
  {
    $this->subscriptionTaxesAndComplianceSettings = $subscriptionTaxesAndComplianceSettings;
  }
  
  public function getSubscriptionTaxesAndComplianceSettings()
  {
    return $this->subscriptionTaxesAndComplianceSettings;
  }
  
  public function setTrialPeriod($trialPeriod)
  {
    $this->trialPeriod = $trialPeriod;
  }
  
  public function getTrialPeriod()
  {
    return $this->trialPeriod;
  }
}


class_alias(InAppProduct::class, 'Google_Service_AndroidPublisher_InAppProduct');
