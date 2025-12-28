<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class Deal extends \Google\Collection
{
  
  public const BUYER_PERMISSION_TYPE_BUYER_PERMISSION_TYPE_UNSPECIFIED = 'BUYER_PERMISSION_TYPE_UNSPECIFIED';
  
  public const BUYER_PERMISSION_TYPE_NEGOTIATOR_ONLY = 'NEGOTIATOR_ONLY';
  
  public const BUYER_PERMISSION_TYPE_BIDDER = 'BIDDER';
  
  public const DEAL_TYPE_DEAL_TYPE_UNSPECIFIED = 'DEAL_TYPE_UNSPECIFIED';
  
  public const DEAL_TYPE_PREFERRED_DEAL = 'PREFERRED_DEAL';
  
  public const DEAL_TYPE_PRIVATE_AUCTION = 'PRIVATE_AUCTION';
  
  public const DEAL_TYPE_PROGRAMMATIC_GUARANTEED = 'PROGRAMMATIC_GUARANTEED';
  protected $collection_key = 'eligibleSeatIds';
  
  public $billedBuyer;
  
  public $buyer;
  
  public $buyerPermissionType;
  
  public $client;
  
  public $createTime;
  protected $creativeRequirementsType = CreativeRequirements::class;
  protected $creativeRequirementsDataType = '';
  
  public $dealType;
  protected $deliveryControlType = DeliveryControl::class;
  protected $deliveryControlDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $eligibleSeatIds;
  protected $estimatedGrossSpendType = Money::class;
  protected $estimatedGrossSpendDataType = '';
  
  public $flightEndTime;
  
  public $flightStartTime;
  protected $mediaPlannerType = MediaPlanner::class;
  protected $mediaPlannerDataType = '';
  
  public $name;
  protected $preferredDealTermsType = PreferredDealTerms::class;
  protected $preferredDealTermsDataType = '';
  protected $privateAuctionTermsType = PrivateAuctionTerms::class;
  protected $privateAuctionTermsDataType = '';
  protected $programmaticGuaranteedTermsType = ProgrammaticGuaranteedTerms::class;
  protected $programmaticGuaranteedTermsDataType = '';
  
  public $proposalRevision;
  
  public $publisherProfile;
  protected $sellerTimeZoneType = TimeZone::class;
  protected $sellerTimeZoneDataType = '';
  protected $targetingType = MarketplaceTargeting::class;
  protected $targetingDataType = '';
  
  public $updateTime;

  
  public function setBilledBuyer($billedBuyer)
  {
    $this->billedBuyer = $billedBuyer;
  }
  
  public function getBilledBuyer()
  {
    return $this->billedBuyer;
  }
  
  public function setBuyer($buyer)
  {
    $this->buyer = $buyer;
  }
  
  public function getBuyer()
  {
    return $this->buyer;
  }
  
  public function setBuyerPermissionType($buyerPermissionType)
  {
    $this->buyerPermissionType = $buyerPermissionType;
  }
  
  public function getBuyerPermissionType()
  {
    return $this->buyerPermissionType;
  }
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreativeRequirements(CreativeRequirements $creativeRequirements)
  {
    $this->creativeRequirements = $creativeRequirements;
  }
  
  public function getCreativeRequirements()
  {
    return $this->creativeRequirements;
  }
  
  public function setDealType($dealType)
  {
    $this->dealType = $dealType;
  }
  
  public function getDealType()
  {
    return $this->dealType;
  }
  
  public function setDeliveryControl(DeliveryControl $deliveryControl)
  {
    $this->deliveryControl = $deliveryControl;
  }
  
  public function getDeliveryControl()
  {
    return $this->deliveryControl;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEligibleSeatIds($eligibleSeatIds)
  {
    $this->eligibleSeatIds = $eligibleSeatIds;
  }
  
  public function getEligibleSeatIds()
  {
    return $this->eligibleSeatIds;
  }
  
  public function setEstimatedGrossSpend(Money $estimatedGrossSpend)
  {
    $this->estimatedGrossSpend = $estimatedGrossSpend;
  }
  
  public function getEstimatedGrossSpend()
  {
    return $this->estimatedGrossSpend;
  }
  
  public function setFlightEndTime($flightEndTime)
  {
    $this->flightEndTime = $flightEndTime;
  }
  
  public function getFlightEndTime()
  {
    return $this->flightEndTime;
  }
  
  public function setFlightStartTime($flightStartTime)
  {
    $this->flightStartTime = $flightStartTime;
  }
  
  public function getFlightStartTime()
  {
    return $this->flightStartTime;
  }
  
  public function setMediaPlanner(MediaPlanner $mediaPlanner)
  {
    $this->mediaPlanner = $mediaPlanner;
  }
  
  public function getMediaPlanner()
  {
    return $this->mediaPlanner;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreferredDealTerms(PreferredDealTerms $preferredDealTerms)
  {
    $this->preferredDealTerms = $preferredDealTerms;
  }
  
  public function getPreferredDealTerms()
  {
    return $this->preferredDealTerms;
  }
  
  public function setPrivateAuctionTerms(PrivateAuctionTerms $privateAuctionTerms)
  {
    $this->privateAuctionTerms = $privateAuctionTerms;
  }
  
  public function getPrivateAuctionTerms()
  {
    return $this->privateAuctionTerms;
  }
  
  public function setProgrammaticGuaranteedTerms(ProgrammaticGuaranteedTerms $programmaticGuaranteedTerms)
  {
    $this->programmaticGuaranteedTerms = $programmaticGuaranteedTerms;
  }
  
  public function getProgrammaticGuaranteedTerms()
  {
    return $this->programmaticGuaranteedTerms;
  }
  
  public function setProposalRevision($proposalRevision)
  {
    $this->proposalRevision = $proposalRevision;
  }
  
  public function getProposalRevision()
  {
    return $this->proposalRevision;
  }
  
  public function setPublisherProfile($publisherProfile)
  {
    $this->publisherProfile = $publisherProfile;
  }
  
  public function getPublisherProfile()
  {
    return $this->publisherProfile;
  }
  
  public function setSellerTimeZone(TimeZone $sellerTimeZone)
  {
    $this->sellerTimeZone = $sellerTimeZone;
  }
  
  public function getSellerTimeZone()
  {
    return $this->sellerTimeZone;
  }
  
  public function setTargeting(MarketplaceTargeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Deal::class, 'Google_Service_AuthorizedBuyersMarketplace_Deal');
