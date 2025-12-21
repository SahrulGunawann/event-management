<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductPurchaseOption extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_INACTIVE_PUBLISHED = 'INACTIVE_PUBLISHED';
  protected $collection_key = 'regionalPricingAndAvailabilityConfigs';
  protected $buyOptionType = OneTimeProductBuyPurchaseOption::class;
  protected $buyOptionDataType = '';
  protected $newRegionsConfigType = OneTimeProductPurchaseOptionNewRegionsConfig::class;
  protected $newRegionsConfigDataType = '';
  protected $offerTagsType = OfferTag::class;
  protected $offerTagsDataType = 'array';
  
  public $purchaseOptionId;
  protected $regionalPricingAndAvailabilityConfigsType = OneTimeProductPurchaseOptionRegionalPricingAndAvailabilityConfig::class;
  protected $regionalPricingAndAvailabilityConfigsDataType = 'array';
  protected $rentOptionType = OneTimeProductRentPurchaseOption::class;
  protected $rentOptionDataType = '';
  
  public $state;
  protected $taxAndComplianceSettingsType = PurchaseOptionTaxAndComplianceSettings::class;
  protected $taxAndComplianceSettingsDataType = '';

  
  public function setBuyOption(OneTimeProductBuyPurchaseOption $buyOption)
  {
    $this->buyOption = $buyOption;
  }
  
  public function getBuyOption()
  {
    return $this->buyOption;
  }
  
  public function setNewRegionsConfig(OneTimeProductPurchaseOptionNewRegionsConfig $newRegionsConfig)
  {
    $this->newRegionsConfig = $newRegionsConfig;
  }
  
  public function getNewRegionsConfig()
  {
    return $this->newRegionsConfig;
  }
  
  public function setOfferTags($offerTags)
  {
    $this->offerTags = $offerTags;
  }
  
  public function getOfferTags()
  {
    return $this->offerTags;
  }
  
  public function setPurchaseOptionId($purchaseOptionId)
  {
    $this->purchaseOptionId = $purchaseOptionId;
  }
  
  public function getPurchaseOptionId()
  {
    return $this->purchaseOptionId;
  }
  
  public function setRegionalPricingAndAvailabilityConfigs($regionalPricingAndAvailabilityConfigs)
  {
    $this->regionalPricingAndAvailabilityConfigs = $regionalPricingAndAvailabilityConfigs;
  }
  
  public function getRegionalPricingAndAvailabilityConfigs()
  {
    return $this->regionalPricingAndAvailabilityConfigs;
  }
  
  public function setRentOption(OneTimeProductRentPurchaseOption $rentOption)
  {
    $this->rentOption = $rentOption;
  }
  
  public function getRentOption()
  {
    return $this->rentOption;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTaxAndComplianceSettings(PurchaseOptionTaxAndComplianceSettings $taxAndComplianceSettings)
  {
    $this->taxAndComplianceSettings = $taxAndComplianceSettings;
  }
  
  public function getTaxAndComplianceSettings()
  {
    return $this->taxAndComplianceSettings;
  }
}


class_alias(OneTimeProductPurchaseOption::class, 'Google_Service_AndroidPublisher_OneTimeProductPurchaseOption');
