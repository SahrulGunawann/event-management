<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaMerchantCenterAccountLink extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'feedFilters';
  
  public $branchId;
  protected $feedFiltersType = GoogleCloudRetailV2alphaMerchantCenterAccountLinkMerchantCenterFeedFilter::class;
  protected $feedFiltersDataType = 'array';
  
  public $feedLabel;
  
  public $id;
  
  public $languageCode;
  
  public $merchantCenterAccountId;
  
  public $name;
  
  public $projectId;
  
  public $source;
  
  public $state;

  
  public function setBranchId($branchId)
  {
    $this->branchId = $branchId;
  }
  
  public function getBranchId()
  {
    return $this->branchId;
  }
  
  public function setFeedFilters($feedFilters)
  {
    $this->feedFilters = $feedFilters;
  }
  
  public function getFeedFilters()
  {
    return $this->feedFilters;
  }
  
  public function setFeedLabel($feedLabel)
  {
    $this->feedLabel = $feedLabel;
  }
  
  public function getFeedLabel()
  {
    return $this->feedLabel;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMerchantCenterAccountId($merchantCenterAccountId)
  {
    $this->merchantCenterAccountId = $merchantCenterAccountId;
  }
  
  public function getMerchantCenterAccountId()
  {
    return $this->merchantCenterAccountId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudRetailV2alphaMerchantCenterAccountLink::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaMerchantCenterAccountLink');
