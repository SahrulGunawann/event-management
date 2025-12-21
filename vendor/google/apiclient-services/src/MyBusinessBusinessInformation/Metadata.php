<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Metadata extends \Google\Model
{
  
  public $canDelete;
  
  public $canHaveBusinessCalls;
  
  public $canHaveFoodMenus;
  
  public $canModifyServiceList;
  
  public $canOperateHealthData;
  
  public $canOperateLocalPost;
  
  public $canOperateLodgingData;
  
  public $duplicateLocation;
  
  public $hasGoogleUpdated;
  
  public $hasPendingEdits;
  
  public $hasVoiceOfMerchant;
  
  public $isParticularlyPersonalPlace;
  
  public $mapsUri;
  
  public $newReviewUri;
  
  public $placeId;

  
  public function setCanDelete($canDelete)
  {
    $this->canDelete = $canDelete;
  }
  
  public function getCanDelete()
  {
    return $this->canDelete;
  }
  
  public function setCanHaveBusinessCalls($canHaveBusinessCalls)
  {
    $this->canHaveBusinessCalls = $canHaveBusinessCalls;
  }
  
  public function getCanHaveBusinessCalls()
  {
    return $this->canHaveBusinessCalls;
  }
  
  public function setCanHaveFoodMenus($canHaveFoodMenus)
  {
    $this->canHaveFoodMenus = $canHaveFoodMenus;
  }
  
  public function getCanHaveFoodMenus()
  {
    return $this->canHaveFoodMenus;
  }
  
  public function setCanModifyServiceList($canModifyServiceList)
  {
    $this->canModifyServiceList = $canModifyServiceList;
  }
  
  public function getCanModifyServiceList()
  {
    return $this->canModifyServiceList;
  }
  
  public function setCanOperateHealthData($canOperateHealthData)
  {
    $this->canOperateHealthData = $canOperateHealthData;
  }
  
  public function getCanOperateHealthData()
  {
    return $this->canOperateHealthData;
  }
  
  public function setCanOperateLocalPost($canOperateLocalPost)
  {
    $this->canOperateLocalPost = $canOperateLocalPost;
  }
  
  public function getCanOperateLocalPost()
  {
    return $this->canOperateLocalPost;
  }
  
  public function setCanOperateLodgingData($canOperateLodgingData)
  {
    $this->canOperateLodgingData = $canOperateLodgingData;
  }
  
  public function getCanOperateLodgingData()
  {
    return $this->canOperateLodgingData;
  }
  
  public function setDuplicateLocation($duplicateLocation)
  {
    $this->duplicateLocation = $duplicateLocation;
  }
  
  public function getDuplicateLocation()
  {
    return $this->duplicateLocation;
  }
  
  public function setHasGoogleUpdated($hasGoogleUpdated)
  {
    $this->hasGoogleUpdated = $hasGoogleUpdated;
  }
  
  public function getHasGoogleUpdated()
  {
    return $this->hasGoogleUpdated;
  }
  
  public function setHasPendingEdits($hasPendingEdits)
  {
    $this->hasPendingEdits = $hasPendingEdits;
  }
  
  public function getHasPendingEdits()
  {
    return $this->hasPendingEdits;
  }
  
  public function setHasVoiceOfMerchant($hasVoiceOfMerchant)
  {
    $this->hasVoiceOfMerchant = $hasVoiceOfMerchant;
  }
  
  public function getHasVoiceOfMerchant()
  {
    return $this->hasVoiceOfMerchant;
  }
  
  public function setIsParticularlyPersonalPlace($isParticularlyPersonalPlace)
  {
    $this->isParticularlyPersonalPlace = $isParticularlyPersonalPlace;
  }
  
  public function getIsParticularlyPersonalPlace()
  {
    return $this->isParticularlyPersonalPlace;
  }
  
  public function setMapsUri($mapsUri)
  {
    $this->mapsUri = $mapsUri;
  }
  
  public function getMapsUri()
  {
    return $this->mapsUri;
  }
  
  public function setNewReviewUri($newReviewUri)
  {
    $this->newReviewUri = $newReviewUri;
  }
  
  public function getNewReviewUri()
  {
    return $this->newReviewUri;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
}


class_alias(Metadata::class, 'Google_Service_MyBusinessBusinessInformation_Metadata');
