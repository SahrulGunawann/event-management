<?php


namespace Google\Service\DisplayVideo;

class CustomBiddingAlgorithm extends \Google\Collection
{
  
  public const CUSTOM_BIDDING_ALGORITHM_TYPE_CUSTOM_BIDDING_ALGORITHM_TYPE_UNSPECIFIED = 'CUSTOM_BIDDING_ALGORITHM_TYPE_UNSPECIFIED';
  
  public const CUSTOM_BIDDING_ALGORITHM_TYPE_SCRIPT_BASED = 'SCRIPT_BASED';
  
  public const CUSTOM_BIDDING_ALGORITHM_TYPE_RULE_BASED = 'RULE_BASED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public const THIRD_PARTY_OPTIMIZATION_PARTNER_UNKNOWN = 'UNKNOWN';
  
  public const THIRD_PARTY_OPTIMIZATION_PARTNER_SCIBIDS = 'SCIBIDS';
  
  public const THIRD_PARTY_OPTIMIZATION_PARTNER_ADELAIDE = 'ADELAIDE';
  protected $collection_key = 'sharedAdvertiserIds';
  
  public $advertiserId;
  
  public $customBiddingAlgorithmId;
  
  public $customBiddingAlgorithmType;
  
  public $displayName;
  
  public $entityStatus;
  protected $modelDetailsType = CustomBiddingModelDetails::class;
  protected $modelDetailsDataType = 'array';
  
  public $name;
  
  public $partnerId;
  
  public $sharedAdvertiserIds;
  
  public $thirdPartyOptimizationPartner;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setCustomBiddingAlgorithmId($customBiddingAlgorithmId)
  {
    $this->customBiddingAlgorithmId = $customBiddingAlgorithmId;
  }
  
  public function getCustomBiddingAlgorithmId()
  {
    return $this->customBiddingAlgorithmId;
  }
  
  public function setCustomBiddingAlgorithmType($customBiddingAlgorithmType)
  {
    $this->customBiddingAlgorithmType = $customBiddingAlgorithmType;
  }
  
  public function getCustomBiddingAlgorithmType()
  {
    return $this->customBiddingAlgorithmType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
  
  public function setModelDetails($modelDetails)
  {
    $this->modelDetails = $modelDetails;
  }
  
  public function getModelDetails()
  {
    return $this->modelDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartnerId($partnerId)
  {
    $this->partnerId = $partnerId;
  }
  
  public function getPartnerId()
  {
    return $this->partnerId;
  }
  
  public function setSharedAdvertiserIds($sharedAdvertiserIds)
  {
    $this->sharedAdvertiserIds = $sharedAdvertiserIds;
  }
  
  public function getSharedAdvertiserIds()
  {
    return $this->sharedAdvertiserIds;
  }
  
  public function setThirdPartyOptimizationPartner($thirdPartyOptimizationPartner)
  {
    $this->thirdPartyOptimizationPartner = $thirdPartyOptimizationPartner;
  }
  
  public function getThirdPartyOptimizationPartner()
  {
    return $this->thirdPartyOptimizationPartner;
  }
}


class_alias(CustomBiddingAlgorithm::class, 'Google_Service_DisplayVideo_CustomBiddingAlgorithm');
