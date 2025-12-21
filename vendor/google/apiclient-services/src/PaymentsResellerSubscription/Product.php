<?php


namespace Google\Service\PaymentsResellerSubscription;

class Product extends \Google\Collection
{
  
  public const PRODUCT_TYPE_PRODUCT_TYPE_UNSPECIFIED = 'PRODUCT_TYPE_UNSPECIFIED';
  
  public const PRODUCT_TYPE_PRODUCT_TYPE_SUBSCRIPTION = 'PRODUCT_TYPE_SUBSCRIPTION';
  
  public const PRODUCT_TYPE_PRODUCT_TYPE_BUNDLE_SUBSCRIPTION = 'PRODUCT_TYPE_BUNDLE_SUBSCRIPTION';
  protected $collection_key = 'titles';
  protected $bundleDetailsType = ProductBundleDetails::class;
  protected $bundleDetailsDataType = '';
  protected $finiteBillingCycleDetailsType = FiniteBillingCycleDetails::class;
  protected $finiteBillingCycleDetailsDataType = '';
  
  public $name;
  protected $priceConfigsType = ProductPriceConfig::class;
  protected $priceConfigsDataType = 'array';
  
  public $productType;
  
  public $regionCodes;
  protected $subscriptionBillingCycleDurationType = Duration::class;
  protected $subscriptionBillingCycleDurationDataType = '';
  protected $titlesType = GoogleTypeLocalizedText::class;
  protected $titlesDataType = 'array';

  
  public function setBundleDetails(ProductBundleDetails $bundleDetails)
  {
    $this->bundleDetails = $bundleDetails;
  }
  
  public function getBundleDetails()
  {
    return $this->bundleDetails;
  }
  
  public function setFiniteBillingCycleDetails(FiniteBillingCycleDetails $finiteBillingCycleDetails)
  {
    $this->finiteBillingCycleDetails = $finiteBillingCycleDetails;
  }
  
  public function getFiniteBillingCycleDetails()
  {
    return $this->finiteBillingCycleDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPriceConfigs($priceConfigs)
  {
    $this->priceConfigs = $priceConfigs;
  }
  
  public function getPriceConfigs()
  {
    return $this->priceConfigs;
  }
  
  public function setProductType($productType)
  {
    $this->productType = $productType;
  }
  
  public function getProductType()
  {
    return $this->productType;
  }
  
  public function setRegionCodes($regionCodes)
  {
    $this->regionCodes = $regionCodes;
  }
  
  public function getRegionCodes()
  {
    return $this->regionCodes;
  }
  
  public function setSubscriptionBillingCycleDuration(Duration $subscriptionBillingCycleDuration)
  {
    $this->subscriptionBillingCycleDuration = $subscriptionBillingCycleDuration;
  }
  
  public function getSubscriptionBillingCycleDuration()
  {
    return $this->subscriptionBillingCycleDuration;
  }
  
  public function setTitles($titles)
  {
    $this->titles = $titles;
  }
  
  public function getTitles()
  {
    return $this->titles;
  }
}


class_alias(Product::class, 'Google_Service_PaymentsResellerSubscription_Product');
