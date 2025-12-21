<?php


namespace Google\Service\Books;

class VolumeUserInfo extends \Google\Model
{
  
  public $acquiredTime;
  
  public $acquisitionType;
  protected $copyType = VolumeUserInfoCopy::class;
  protected $copyDataType = '';
  
  public $entitlementType;
  protected $familySharingType = VolumeUserInfoFamilySharing::class;
  protected $familySharingDataType = '';
  
  public $isFamilySharedFromUser;
  
  public $isFamilySharedToUser;
  
  public $isFamilySharingAllowed;
  
  public $isFamilySharingDisabledByFop;
  
  public $isInMyBooks;
  
  public $isPreordered;
  
  public $isPurchased;
  
  public $isUploaded;
  protected $readingPositionType = ReadingPosition::class;
  protected $readingPositionDataType = '';
  protected $rentalPeriodType = VolumeUserInfoRentalPeriod::class;
  protected $rentalPeriodDataType = '';
  
  public $rentalState;
  protected $reviewType = Review::class;
  protected $reviewDataType = '';
  
  public $updated;
  protected $userUploadedVolumeInfoType = VolumeUserInfoUserUploadedVolumeInfo::class;
  protected $userUploadedVolumeInfoDataType = '';

  
  public function setAcquiredTime($acquiredTime)
  {
    $this->acquiredTime = $acquiredTime;
  }
  
  public function getAcquiredTime()
  {
    return $this->acquiredTime;
  }
  
  public function setAcquisitionType($acquisitionType)
  {
    $this->acquisitionType = $acquisitionType;
  }
  
  public function getAcquisitionType()
  {
    return $this->acquisitionType;
  }
  
  public function setCopy(VolumeUserInfoCopy $copy)
  {
    $this->copy = $copy;
  }
  
  public function getCopy()
  {
    return $this->copy;
  }
  
  public function setEntitlementType($entitlementType)
  {
    $this->entitlementType = $entitlementType;
  }
  
  public function getEntitlementType()
  {
    return $this->entitlementType;
  }
  
  public function setFamilySharing(VolumeUserInfoFamilySharing $familySharing)
  {
    $this->familySharing = $familySharing;
  }
  
  public function getFamilySharing()
  {
    return $this->familySharing;
  }
  
  public function setIsFamilySharedFromUser($isFamilySharedFromUser)
  {
    $this->isFamilySharedFromUser = $isFamilySharedFromUser;
  }
  
  public function getIsFamilySharedFromUser()
  {
    return $this->isFamilySharedFromUser;
  }
  
  public function setIsFamilySharedToUser($isFamilySharedToUser)
  {
    $this->isFamilySharedToUser = $isFamilySharedToUser;
  }
  
  public function getIsFamilySharedToUser()
  {
    return $this->isFamilySharedToUser;
  }
  
  public function setIsFamilySharingAllowed($isFamilySharingAllowed)
  {
    $this->isFamilySharingAllowed = $isFamilySharingAllowed;
  }
  
  public function getIsFamilySharingAllowed()
  {
    return $this->isFamilySharingAllowed;
  }
  
  public function setIsFamilySharingDisabledByFop($isFamilySharingDisabledByFop)
  {
    $this->isFamilySharingDisabledByFop = $isFamilySharingDisabledByFop;
  }
  
  public function getIsFamilySharingDisabledByFop()
  {
    return $this->isFamilySharingDisabledByFop;
  }
  
  public function setIsInMyBooks($isInMyBooks)
  {
    $this->isInMyBooks = $isInMyBooks;
  }
  
  public function getIsInMyBooks()
  {
    return $this->isInMyBooks;
  }
  
  public function setIsPreordered($isPreordered)
  {
    $this->isPreordered = $isPreordered;
  }
  
  public function getIsPreordered()
  {
    return $this->isPreordered;
  }
  
  public function setIsPurchased($isPurchased)
  {
    $this->isPurchased = $isPurchased;
  }
  
  public function getIsPurchased()
  {
    return $this->isPurchased;
  }
  
  public function setIsUploaded($isUploaded)
  {
    $this->isUploaded = $isUploaded;
  }
  
  public function getIsUploaded()
  {
    return $this->isUploaded;
  }
  
  public function setReadingPosition(ReadingPosition $readingPosition)
  {
    $this->readingPosition = $readingPosition;
  }
  
  public function getReadingPosition()
  {
    return $this->readingPosition;
  }
  
  public function setRentalPeriod(VolumeUserInfoRentalPeriod $rentalPeriod)
  {
    $this->rentalPeriod = $rentalPeriod;
  }
  
  public function getRentalPeriod()
  {
    return $this->rentalPeriod;
  }
  
  public function setRentalState($rentalState)
  {
    $this->rentalState = $rentalState;
  }
  
  public function getRentalState()
  {
    return $this->rentalState;
  }
  
  public function setReview(Review $review)
  {
    $this->review = $review;
  }
  
  public function getReview()
  {
    return $this->review;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
  
  public function setUserUploadedVolumeInfo(VolumeUserInfoUserUploadedVolumeInfo $userUploadedVolumeInfo)
  {
    $this->userUploadedVolumeInfo = $userUploadedVolumeInfo;
  }
  
  public function getUserUploadedVolumeInfo()
  {
    return $this->userUploadedVolumeInfo;
  }
}


class_alias(VolumeUserInfo::class, 'Google_Service_Books_VolumeUserInfo');
