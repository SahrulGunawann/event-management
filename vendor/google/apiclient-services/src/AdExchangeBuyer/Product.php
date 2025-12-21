<?php


namespace Google\Service\AdExchangeBuyer;

class Product extends \Google\Collection
{
  protected $collection_key = 'sharedTargetings';
  protected $billedBuyerType = Buyer::class;
  protected $billedBuyerDataType = '';
  protected $buyerType = Buyer::class;
  protected $buyerDataType = '';
  public $creationTimeMs;
  protected $creatorContactsType = ContactInformation::class;
  protected $creatorContactsDataType = 'array';
  public $creatorRole;
  protected $deliveryControlType = DeliveryControl::class;
  protected $deliveryControlDataType = '';
  public $flightEndTimeMs;
  public $flightStartTimeMs;
  public $hasCreatorSignedOff;
  public $inventorySource;
  public $kind;
  protected $labelsType = MarketplaceLabel::class;
  protected $labelsDataType = 'array';
  public $lastUpdateTimeMs;
  public $legacyOfferId;
  public $marketplacePublisherProfileId;
  public $name;
  public $privateAuctionId;
  public $productId;
  public $publisherProfileId;
  protected $publisherProvidedForecastType = PublisherProvidedForecast::class;
  protected $publisherProvidedForecastDataType = '';
  public $revisionNumber;
  protected $sellerType = Seller::class;
  protected $sellerDataType = '';
  protected $sharedTargetingsType = SharedTargeting::class;
  protected $sharedTargetingsDataType = 'array';
  public $state;
  public $syndicationProduct;
  protected $termsType = DealTerms::class;
  protected $termsDataType = '';
  public $webPropertyCode;

  
  public function setBilledBuyer(Buyer $billedBuyer)
  {
    $this->billedBuyer = $billedBuyer;
  }
  
  public function getBilledBuyer()
  {
    return $this->billedBuyer;
  }
  
  public function setBuyer(Buyer $buyer)
  {
    $this->buyer = $buyer;
  }
  
  public function getBuyer()
  {
    return $this->buyer;
  }
  public function setCreationTimeMs($creationTimeMs)
  {
    $this->creationTimeMs = $creationTimeMs;
  }
  public function getCreationTimeMs()
  {
    return $this->creationTimeMs;
  }
  
  public function setCreatorContacts($creatorContacts)
  {
    $this->creatorContacts = $creatorContacts;
  }
  
  public function getCreatorContacts()
  {
    return $this->creatorContacts;
  }
  public function setCreatorRole($creatorRole)
  {
    $this->creatorRole = $creatorRole;
  }
  public function getCreatorRole()
  {
    return $this->creatorRole;
  }
  
  public function setDeliveryControl(DeliveryControl $deliveryControl)
  {
    $this->deliveryControl = $deliveryControl;
  }
  
  public function getDeliveryControl()
  {
    return $this->deliveryControl;
  }
  public function setFlightEndTimeMs($flightEndTimeMs)
  {
    $this->flightEndTimeMs = $flightEndTimeMs;
  }
  public function getFlightEndTimeMs()
  {
    return $this->flightEndTimeMs;
  }
  public function setFlightStartTimeMs($flightStartTimeMs)
  {
    $this->flightStartTimeMs = $flightStartTimeMs;
  }
  public function getFlightStartTimeMs()
  {
    return $this->flightStartTimeMs;
  }
  public function setHasCreatorSignedOff($hasCreatorSignedOff)
  {
    $this->hasCreatorSignedOff = $hasCreatorSignedOff;
  }
  public function getHasCreatorSignedOff()
  {
    return $this->hasCreatorSignedOff;
  }
  public function setInventorySource($inventorySource)
  {
    $this->inventorySource = $inventorySource;
  }
  public function getInventorySource()
  {
    return $this->inventorySource;
  }
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  public function setLastUpdateTimeMs($lastUpdateTimeMs)
  {
    $this->lastUpdateTimeMs = $lastUpdateTimeMs;
  }
  public function getLastUpdateTimeMs()
  {
    return $this->lastUpdateTimeMs;
  }
  public function setLegacyOfferId($legacyOfferId)
  {
    $this->legacyOfferId = $legacyOfferId;
  }
  public function getLegacyOfferId()
  {
    return $this->legacyOfferId;
  }
  public function setMarketplacePublisherProfileId($marketplacePublisherProfileId)
  {
    $this->marketplacePublisherProfileId = $marketplacePublisherProfileId;
  }
  public function getMarketplacePublisherProfileId()
  {
    return $this->marketplacePublisherProfileId;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  public function setPrivateAuctionId($privateAuctionId)
  {
    $this->privateAuctionId = $privateAuctionId;
  }
  public function getPrivateAuctionId()
  {
    return $this->privateAuctionId;
  }
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  public function getProductId()
  {
    return $this->productId;
  }
  public function setPublisherProfileId($publisherProfileId)
  {
    $this->publisherProfileId = $publisherProfileId;
  }
  public function getPublisherProfileId()
  {
    return $this->publisherProfileId;
  }
  
  public function setPublisherProvidedForecast(PublisherProvidedForecast $publisherProvidedForecast)
  {
    $this->publisherProvidedForecast = $publisherProvidedForecast;
  }
  
  public function getPublisherProvidedForecast()
  {
    return $this->publisherProvidedForecast;
  }
  public function setRevisionNumber($revisionNumber)
  {
    $this->revisionNumber = $revisionNumber;
  }
  public function getRevisionNumber()
  {
    return $this->revisionNumber;
  }
  
  public function setSeller(Seller $seller)
  {
    $this->seller = $seller;
  }
  
  public function getSeller()
  {
    return $this->seller;
  }
  
  public function setSharedTargetings($sharedTargetings)
  {
    $this->sharedTargetings = $sharedTargetings;
  }
  
  public function getSharedTargetings()
  {
    return $this->sharedTargetings;
  }
  public function setState($state)
  {
    $this->state = $state;
  }
  public function getState()
  {
    return $this->state;
  }
  public function setSyndicationProduct($syndicationProduct)
  {
    $this->syndicationProduct = $syndicationProduct;
  }
  public function getSyndicationProduct()
  {
    return $this->syndicationProduct;
  }
  
  public function setTerms(DealTerms $terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
  public function setWebPropertyCode($webPropertyCode)
  {
    $this->webPropertyCode = $webPropertyCode;
  }
  public function getWebPropertyCode()
  {
    return $this->webPropertyCode;
  }
}


class_alias(Product::class, 'Google_Service_AdExchangeBuyer_Product');
