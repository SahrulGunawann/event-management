<?php


namespace Google\Service\RealTimeBidding;

class CreativeServingDecision extends \Google\Collection
{
  
  public const DETECTED_CATEGORIES_TAXONOMY_AD_CATEGORY_TAXONOMY_UNSPECIFIED = 'AD_CATEGORY_TAXONOMY_UNSPECIFIED';
  
  public const DETECTED_CATEGORIES_TAXONOMY_GOOGLE_AD_CATEGORY_TAXONOMY = 'GOOGLE_AD_CATEGORY_TAXONOMY';
  
  public const DETECTED_CATEGORIES_TAXONOMY_IAB_CONTENT_1_0 = 'IAB_CONTENT_1_0';
  protected $collection_key = 'detectedVendorIds';
  protected $adTechnologyProvidersType = AdTechnologyProviders::class;
  protected $adTechnologyProvidersDataType = '';
  protected $chinaPolicyComplianceType = PolicyCompliance::class;
  protected $chinaPolicyComplianceDataType = '';
  protected $dealsPolicyComplianceType = PolicyCompliance::class;
  protected $dealsPolicyComplianceDataType = '';
  protected $detectedAdvertisersType = AdvertiserAndBrand::class;
  protected $detectedAdvertisersDataType = 'array';
  
  public $detectedAttributes;
  
  public $detectedCategories;
  
  public $detectedCategoriesTaxonomy;
  
  public $detectedClickThroughUrls;
  
  public $detectedDomains;
  
  public $detectedLanguages;
  
  public $detectedProductCategories;
  
  public $detectedSensitiveCategories;
  
  public $detectedVendorIds;
  
  public $lastStatusUpdate;
  protected $networkPolicyComplianceType = PolicyCompliance::class;
  protected $networkPolicyComplianceDataType = '';
  protected $platformPolicyComplianceType = PolicyCompliance::class;
  protected $platformPolicyComplianceDataType = '';
  protected $russiaPolicyComplianceType = PolicyCompliance::class;
  protected $russiaPolicyComplianceDataType = '';

  
  public function setAdTechnologyProviders(AdTechnologyProviders $adTechnologyProviders)
  {
    $this->adTechnologyProviders = $adTechnologyProviders;
  }
  
  public function getAdTechnologyProviders()
  {
    return $this->adTechnologyProviders;
  }
  
  public function setChinaPolicyCompliance(PolicyCompliance $chinaPolicyCompliance)
  {
    $this->chinaPolicyCompliance = $chinaPolicyCompliance;
  }
  
  public function getChinaPolicyCompliance()
  {
    return $this->chinaPolicyCompliance;
  }
  
  public function setDealsPolicyCompliance(PolicyCompliance $dealsPolicyCompliance)
  {
    $this->dealsPolicyCompliance = $dealsPolicyCompliance;
  }
  
  public function getDealsPolicyCompliance()
  {
    return $this->dealsPolicyCompliance;
  }
  
  public function setDetectedAdvertisers($detectedAdvertisers)
  {
    $this->detectedAdvertisers = $detectedAdvertisers;
  }
  
  public function getDetectedAdvertisers()
  {
    return $this->detectedAdvertisers;
  }
  
  public function setDetectedAttributes($detectedAttributes)
  {
    $this->detectedAttributes = $detectedAttributes;
  }
  
  public function getDetectedAttributes()
  {
    return $this->detectedAttributes;
  }
  
  public function setDetectedCategories($detectedCategories)
  {
    $this->detectedCategories = $detectedCategories;
  }
  
  public function getDetectedCategories()
  {
    return $this->detectedCategories;
  }
  
  public function setDetectedCategoriesTaxonomy($detectedCategoriesTaxonomy)
  {
    $this->detectedCategoriesTaxonomy = $detectedCategoriesTaxonomy;
  }
  
  public function getDetectedCategoriesTaxonomy()
  {
    return $this->detectedCategoriesTaxonomy;
  }
  
  public function setDetectedClickThroughUrls($detectedClickThroughUrls)
  {
    $this->detectedClickThroughUrls = $detectedClickThroughUrls;
  }
  
  public function getDetectedClickThroughUrls()
  {
    return $this->detectedClickThroughUrls;
  }
  
  public function setDetectedDomains($detectedDomains)
  {
    $this->detectedDomains = $detectedDomains;
  }
  
  public function getDetectedDomains()
  {
    return $this->detectedDomains;
  }
  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
  
  public function setDetectedProductCategories($detectedProductCategories)
  {
    $this->detectedProductCategories = $detectedProductCategories;
  }
  
  public function getDetectedProductCategories()
  {
    return $this->detectedProductCategories;
  }
  
  public function setDetectedSensitiveCategories($detectedSensitiveCategories)
  {
    $this->detectedSensitiveCategories = $detectedSensitiveCategories;
  }
  
  public function getDetectedSensitiveCategories()
  {
    return $this->detectedSensitiveCategories;
  }
  
  public function setDetectedVendorIds($detectedVendorIds)
  {
    $this->detectedVendorIds = $detectedVendorIds;
  }
  
  public function getDetectedVendorIds()
  {
    return $this->detectedVendorIds;
  }
  
  public function setLastStatusUpdate($lastStatusUpdate)
  {
    $this->lastStatusUpdate = $lastStatusUpdate;
  }
  
  public function getLastStatusUpdate()
  {
    return $this->lastStatusUpdate;
  }
  
  public function setNetworkPolicyCompliance(PolicyCompliance $networkPolicyCompliance)
  {
    $this->networkPolicyCompliance = $networkPolicyCompliance;
  }
  
  public function getNetworkPolicyCompliance()
  {
    return $this->networkPolicyCompliance;
  }
  
  public function setPlatformPolicyCompliance(PolicyCompliance $platformPolicyCompliance)
  {
    $this->platformPolicyCompliance = $platformPolicyCompliance;
  }
  
  public function getPlatformPolicyCompliance()
  {
    return $this->platformPolicyCompliance;
  }
  
  public function setRussiaPolicyCompliance(PolicyCompliance $russiaPolicyCompliance)
  {
    $this->russiaPolicyCompliance = $russiaPolicyCompliance;
  }
  
  public function getRussiaPolicyCompliance()
  {
    return $this->russiaPolicyCompliance;
  }
}


class_alias(CreativeServingDecision::class, 'Google_Service_RealTimeBidding_CreativeServingDecision');
