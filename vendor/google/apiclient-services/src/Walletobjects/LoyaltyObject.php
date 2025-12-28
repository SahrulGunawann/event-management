<?php


namespace Google\Service\Walletobjects;

class LoyaltyObject extends \Google\Collection
{
  
  public const NOTIFY_PREFERENCE_NOTIFICATION_SETTINGS_FOR_UPDATES_UNSPECIFIED = 'NOTIFICATION_SETTINGS_FOR_UPDATES_UNSPECIFIED';
  
  public const NOTIFY_PREFERENCE_NOTIFY_ON_UPDATE = 'NOTIFY_ON_UPDATE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_active = 'active';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_completed = 'completed';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const STATE_expired = 'expired';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_inactive = 'inactive';
  protected $collection_key = 'valueAddedModuleData';
  
  public $accountId;
  
  public $accountName;
  protected $appLinkDataType = AppLinkData::class;
  protected $appLinkDataDataType = '';
  protected $barcodeType = Barcode::class;
  protected $barcodeDataType = '';
  
  public $classId;
  protected $classReferenceType = LoyaltyClass::class;
  protected $classReferenceDataType = '';
  
  public $disableExpirationNotification;
  protected $groupingInfoType = GroupingInfo::class;
  protected $groupingInfoDataType = '';
  
  public $hasLinkedDevice;
  
  public $hasUsers;
  protected $heroImageType = Image::class;
  protected $heroImageDataType = '';
  
  public $id;
  protected $imageModulesDataType = ImageModuleData::class;
  protected $imageModulesDataDataType = 'array';
  protected $infoModuleDataType = InfoModuleData::class;
  protected $infoModuleDataDataType = '';
  
  public $kind;
  
  public $linkedObjectIds;
  
  public $linkedOfferIds;
  protected $linksModuleDataType = LinksModuleData::class;
  protected $linksModuleDataDataType = '';
  protected $locationsType = LatLongPoint::class;
  protected $locationsDataType = 'array';
  protected $loyaltyPointsType = LoyaltyPoints::class;
  protected $loyaltyPointsDataType = '';
  protected $merchantLocationsType = MerchantLocation::class;
  protected $merchantLocationsDataType = 'array';
  protected $messagesType = Message::class;
  protected $messagesDataType = 'array';
  
  public $notifyPreference;
  protected $passConstraintsType = PassConstraints::class;
  protected $passConstraintsDataType = '';
  protected $rotatingBarcodeType = RotatingBarcode::class;
  protected $rotatingBarcodeDataType = '';
  protected $saveRestrictionsType = SaveRestrictions::class;
  protected $saveRestrictionsDataType = '';
  protected $secondaryLoyaltyPointsType = LoyaltyPoints::class;
  protected $secondaryLoyaltyPointsDataType = '';
  
  public $smartTapRedemptionValue;
  
  public $state;
  protected $textModulesDataType = TextModuleData::class;
  protected $textModulesDataDataType = 'array';
  protected $validTimeIntervalType = TimeInterval::class;
  protected $validTimeIntervalDataType = '';
  protected $valueAddedModuleDataType = ValueAddedModuleData::class;
  protected $valueAddedModuleDataDataType = 'array';
  
  public $version;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAccountName($accountName)
  {
    $this->accountName = $accountName;
  }
  
  public function getAccountName()
  {
    return $this->accountName;
  }
  
  public function setAppLinkData(AppLinkData $appLinkData)
  {
    $this->appLinkData = $appLinkData;
  }
  
  public function getAppLinkData()
  {
    return $this->appLinkData;
  }
  
  public function setBarcode(Barcode $barcode)
  {
    $this->barcode = $barcode;
  }
  
  public function getBarcode()
  {
    return $this->barcode;
  }
  
  public function setClassId($classId)
  {
    $this->classId = $classId;
  }
  
  public function getClassId()
  {
    return $this->classId;
  }
  
  public function setClassReference(LoyaltyClass $classReference)
  {
    $this->classReference = $classReference;
  }
  
  public function getClassReference()
  {
    return $this->classReference;
  }
  
  public function setDisableExpirationNotification($disableExpirationNotification)
  {
    $this->disableExpirationNotification = $disableExpirationNotification;
  }
  
  public function getDisableExpirationNotification()
  {
    return $this->disableExpirationNotification;
  }
  
  public function setGroupingInfo(GroupingInfo $groupingInfo)
  {
    $this->groupingInfo = $groupingInfo;
  }
  
  public function getGroupingInfo()
  {
    return $this->groupingInfo;
  }
  
  public function setHasLinkedDevice($hasLinkedDevice)
  {
    $this->hasLinkedDevice = $hasLinkedDevice;
  }
  
  public function getHasLinkedDevice()
  {
    return $this->hasLinkedDevice;
  }
  
  public function setHasUsers($hasUsers)
  {
    $this->hasUsers = $hasUsers;
  }
  
  public function getHasUsers()
  {
    return $this->hasUsers;
  }
  
  public function setHeroImage(Image $heroImage)
  {
    $this->heroImage = $heroImage;
  }
  
  public function getHeroImage()
  {
    return $this->heroImage;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImageModulesData($imageModulesData)
  {
    $this->imageModulesData = $imageModulesData;
  }
  
  public function getImageModulesData()
  {
    return $this->imageModulesData;
  }
  
  public function setInfoModuleData(InfoModuleData $infoModuleData)
  {
    $this->infoModuleData = $infoModuleData;
  }
  
  public function getInfoModuleData()
  {
    return $this->infoModuleData;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLinkedObjectIds($linkedObjectIds)
  {
    $this->linkedObjectIds = $linkedObjectIds;
  }
  
  public function getLinkedObjectIds()
  {
    return $this->linkedObjectIds;
  }
  
  public function setLinkedOfferIds($linkedOfferIds)
  {
    $this->linkedOfferIds = $linkedOfferIds;
  }
  
  public function getLinkedOfferIds()
  {
    return $this->linkedOfferIds;
  }
  
  public function setLinksModuleData(LinksModuleData $linksModuleData)
  {
    $this->linksModuleData = $linksModuleData;
  }
  
  public function getLinksModuleData()
  {
    return $this->linksModuleData;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setLoyaltyPoints(LoyaltyPoints $loyaltyPoints)
  {
    $this->loyaltyPoints = $loyaltyPoints;
  }
  
  public function getLoyaltyPoints()
  {
    return $this->loyaltyPoints;
  }
  
  public function setMerchantLocations($merchantLocations)
  {
    $this->merchantLocations = $merchantLocations;
  }
  
  public function getMerchantLocations()
  {
    return $this->merchantLocations;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setNotifyPreference($notifyPreference)
  {
    $this->notifyPreference = $notifyPreference;
  }
  
  public function getNotifyPreference()
  {
    return $this->notifyPreference;
  }
  
  public function setPassConstraints(PassConstraints $passConstraints)
  {
    $this->passConstraints = $passConstraints;
  }
  
  public function getPassConstraints()
  {
    return $this->passConstraints;
  }
  
  public function setRotatingBarcode(RotatingBarcode $rotatingBarcode)
  {
    $this->rotatingBarcode = $rotatingBarcode;
  }
  
  public function getRotatingBarcode()
  {
    return $this->rotatingBarcode;
  }
  
  public function setSaveRestrictions(SaveRestrictions $saveRestrictions)
  {
    $this->saveRestrictions = $saveRestrictions;
  }
  
  public function getSaveRestrictions()
  {
    return $this->saveRestrictions;
  }
  
  public function setSecondaryLoyaltyPoints(LoyaltyPoints $secondaryLoyaltyPoints)
  {
    $this->secondaryLoyaltyPoints = $secondaryLoyaltyPoints;
  }
  
  public function getSecondaryLoyaltyPoints()
  {
    return $this->secondaryLoyaltyPoints;
  }
  
  public function setSmartTapRedemptionValue($smartTapRedemptionValue)
  {
    $this->smartTapRedemptionValue = $smartTapRedemptionValue;
  }
  
  public function getSmartTapRedemptionValue()
  {
    return $this->smartTapRedemptionValue;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTextModulesData($textModulesData)
  {
    $this->textModulesData = $textModulesData;
  }
  
  public function getTextModulesData()
  {
    return $this->textModulesData;
  }
  
  public function setValidTimeInterval(TimeInterval $validTimeInterval)
  {
    $this->validTimeInterval = $validTimeInterval;
  }
  
  public function getValidTimeInterval()
  {
    return $this->validTimeInterval;
  }
  
  public function setValueAddedModuleData($valueAddedModuleData)
  {
    $this->valueAddedModuleData = $valueAddedModuleData;
  }
  
  public function getValueAddedModuleData()
  {
    return $this->valueAddedModuleData;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(LoyaltyObject::class, 'Google_Service_Walletobjects_LoyaltyObject');
