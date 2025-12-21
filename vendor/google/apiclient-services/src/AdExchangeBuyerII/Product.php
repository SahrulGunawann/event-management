<?php


namespace Google\Service\AdExchangeBuyerII;

class Product extends \Google\Collection
{
  
  public const SYNDICATION_PRODUCT_SYNDICATION_PRODUCT_UNSPECIFIED = 'SYNDICATION_PRODUCT_UNSPECIFIED';
  
  public const SYNDICATION_PRODUCT_CONTENT = 'CONTENT';
  
  public const SYNDICATION_PRODUCT_MOBILE = 'MOBILE';
  
  public const SYNDICATION_PRODUCT_VIDEO = 'VIDEO';
  
  public const SYNDICATION_PRODUCT_GAMES = 'GAMES';
  protected $collection_key = 'targetingCriterion';
  
  public $availableEndTime;
  
  public $availableStartTime;
  
  public $createTime;
  protected $creatorContactsType = ContactInformation::class;
  protected $creatorContactsDataType = 'array';
  
  public $displayName;
  
  public $hasCreatorSignedOff;
  
  public $productId;
  
  public $productRevision;
  
  public $publisherProfileId;
  protected $sellerType = Seller::class;
  protected $sellerDataType = '';
  
  public $syndicationProduct;
  protected $targetingCriterionType = TargetingCriteria::class;
  protected $targetingCriterionDataType = 'array';
  protected $termsType = DealTerms::class;
  protected $termsDataType = '';
  
  public $updateTime;
  
  public $webPropertyCode;

  
  public function setAvailableEndTime($availableEndTime)
  {
    $this->availableEndTime = $availableEndTime;
  }
  
  public function getAvailableEndTime()
  {
    return $this->availableEndTime;
  }
  
  public function setAvailableStartTime($availableStartTime)
  {
    $this->availableStartTime = $availableStartTime;
  }
  
  public function getAvailableStartTime()
  {
    return $this->availableStartTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorContacts($creatorContacts)
  {
    $this->creatorContacts = $creatorContacts;
  }
  
  public function getCreatorContacts()
  {
    return $this->creatorContacts;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHasCreatorSignedOff($hasCreatorSignedOff)
  {
    $this->hasCreatorSignedOff = $hasCreatorSignedOff;
  }
  
  public function getHasCreatorSignedOff()
  {
    return $this->hasCreatorSignedOff;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setProductRevision($productRevision)
  {
    $this->productRevision = $productRevision;
  }
  
  public function getProductRevision()
  {
    return $this->productRevision;
  }
  
  public function setPublisherProfileId($publisherProfileId)
  {
    $this->publisherProfileId = $publisherProfileId;
  }
  
  public function getPublisherProfileId()
  {
    return $this->publisherProfileId;
  }
  
  public function setSeller(Seller $seller)
  {
    $this->seller = $seller;
  }
  
  public function getSeller()
  {
    return $this->seller;
  }
  
  public function setSyndicationProduct($syndicationProduct)
  {
    $this->syndicationProduct = $syndicationProduct;
  }
  
  public function getSyndicationProduct()
  {
    return $this->syndicationProduct;
  }
  
  public function setTargetingCriterion($targetingCriterion)
  {
    $this->targetingCriterion = $targetingCriterion;
  }
  
  public function getTargetingCriterion()
  {
    return $this->targetingCriterion;
  }
  
  public function setTerms(DealTerms $terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(Product::class, 'Google_Service_AdExchangeBuyerII_Product');
