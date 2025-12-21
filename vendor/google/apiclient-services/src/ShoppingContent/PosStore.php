<?php


namespace Google\Service\ShoppingContent;

class PosStore extends \Google\Collection
{
  protected $collection_key = 'gcidCategory';
  
  public $gcidCategory;
  
  public $kind;
  
  public $matchingStatus;
  
  public $matchingStatusHint;
  
  public $phoneNumber;
  
  public $placeId;
  
  public $storeAddress;
  
  public $storeCode;
  
  public $storeName;
  
  public $websiteUrl;

  
  public function setGcidCategory($gcidCategory)
  {
    $this->gcidCategory = $gcidCategory;
  }
  
  public function getGcidCategory()
  {
    return $this->gcidCategory;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMatchingStatus($matchingStatus)
  {
    $this->matchingStatus = $matchingStatus;
  }
  
  public function getMatchingStatus()
  {
    return $this->matchingStatus;
  }
  
  public function setMatchingStatusHint($matchingStatusHint)
  {
    $this->matchingStatusHint = $matchingStatusHint;
  }
  
  public function getMatchingStatusHint()
  {
    return $this->matchingStatusHint;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setStoreAddress($storeAddress)
  {
    $this->storeAddress = $storeAddress;
  }
  
  public function getStoreAddress()
  {
    return $this->storeAddress;
  }
  
  public function setStoreCode($storeCode)
  {
    $this->storeCode = $storeCode;
  }
  
  public function getStoreCode()
  {
    return $this->storeCode;
  }
  
  public function setStoreName($storeName)
  {
    $this->storeName = $storeName;
  }
  
  public function getStoreName()
  {
    return $this->storeName;
  }
  
  public function setWebsiteUrl($websiteUrl)
  {
    $this->websiteUrl = $websiteUrl;
  }
  
  public function getWebsiteUrl()
  {
    return $this->websiteUrl;
  }
}


class_alias(PosStore::class, 'Google_Service_ShoppingContent_PosStore');
