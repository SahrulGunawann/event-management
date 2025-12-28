<?php


namespace Google\Service\Walletobjects;

class TransitObject extends \Google\Collection
{
  public const CONCESSION_CATEGORY_CONCESSION_CATEGORY_UNSPECIFIED = 'CONCESSION_CATEGORY_UNSPECIFIED';
  public const CONCESSION_CATEGORY_ADULT = 'ADULT';
  
  public const CONCESSION_CATEGORY_adult = 'adult';
  public const CONCESSION_CATEGORY_CHILD = 'CHILD';
  
  public const CONCESSION_CATEGORY_child = 'child';
  public const CONCESSION_CATEGORY_SENIOR = 'SENIOR';
  
  public const CONCESSION_CATEGORY_senior = 'senior';
  
  public const NOTIFY_PREFERENCE_NOTIFICATION_SETTINGS_FOR_UPDATES_UNSPECIFIED = 'NOTIFICATION_SETTINGS_FOR_UPDATES_UNSPECIFIED';
  
  public const NOTIFY_PREFERENCE_NOTIFY_ON_UPDATE = 'NOTIFY_ON_UPDATE';
  public const PASSENGER_TYPE_PASSENGER_TYPE_UNSPECIFIED = 'PASSENGER_TYPE_UNSPECIFIED';
  public const PASSENGER_TYPE_SINGLE_PASSENGER = 'SINGLE_PASSENGER';
  
  public const PASSENGER_TYPE_singlePassenger = 'singlePassenger';
  public const PASSENGER_TYPE_MULTIPLE_PASSENGERS = 'MULTIPLE_PASSENGERS';
  
  public const PASSENGER_TYPE_multiplePassengers = 'multiplePassengers';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_active = 'active';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_completed = 'completed';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const STATE_expired = 'expired';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_inactive = 'inactive';
  public const TICKET_STATUS_TICKET_STATUS_UNSPECIFIED = 'TICKET_STATUS_UNSPECIFIED';
  public const TICKET_STATUS_USED = 'USED';
  
  public const TICKET_STATUS_used = 'used';
  public const TICKET_STATUS_REFUNDED = 'REFUNDED';
  
  public const TICKET_STATUS_refunded = 'refunded';
  public const TICKET_STATUS_EXCHANGED = 'EXCHANGED';
  
  public const TICKET_STATUS_exchanged = 'exchanged';
  public const TRIP_TYPE_TRIP_TYPE_UNSPECIFIED = 'TRIP_TYPE_UNSPECIFIED';
  public const TRIP_TYPE_ROUND_TRIP = 'ROUND_TRIP';
  
  public const TRIP_TYPE_roundTrip = 'roundTrip';
  public const TRIP_TYPE_ONE_WAY = 'ONE_WAY';
  
  public const TRIP_TYPE_oneWay = 'oneWay';
  protected $collection_key = 'valueAddedModuleData';
  protected $activationStatusType = ActivationStatus::class;
  protected $activationStatusDataType = '';
  protected $appLinkDataType = AppLinkData::class;
  protected $appLinkDataDataType = '';
  protected $barcodeType = Barcode::class;
  protected $barcodeDataType = '';
  
  public $classId;
  protected $classReferenceType = TransitClass::class;
  protected $classReferenceDataType = '';
  
  public $concessionCategory;
  protected $customConcessionCategoryType = LocalizedString::class;
  protected $customConcessionCategoryDataType = '';
  protected $customTicketStatusType = LocalizedString::class;
  protected $customTicketStatusDataType = '';
  protected $deviceContextType = DeviceContext::class;
  protected $deviceContextDataType = '';
  
  public $disableExpirationNotification;
  protected $groupingInfoType = GroupingInfo::class;
  protected $groupingInfoDataType = '';
  
  public $hasLinkedDevice;
  
  public $hasUsers;
  protected $heroImageType = Image::class;
  protected $heroImageDataType = '';
  
  public $hexBackgroundColor;
  
  public $id;
  protected $imageModulesDataType = ImageModuleData::class;
  protected $imageModulesDataDataType = 'array';
  protected $infoModuleDataType = InfoModuleData::class;
  protected $infoModuleDataDataType = '';
  
  public $linkedObjectIds;
  protected $linksModuleDataType = LinksModuleData::class;
  protected $linksModuleDataDataType = '';
  protected $locationsType = LatLongPoint::class;
  protected $locationsDataType = 'array';
  protected $merchantLocationsType = MerchantLocation::class;
  protected $merchantLocationsDataType = 'array';
  protected $messagesType = Message::class;
  protected $messagesDataType = 'array';
  
  public $notifyPreference;
  protected $passConstraintsType = PassConstraints::class;
  protected $passConstraintsDataType = '';
  
  public $passengerNames;
  
  public $passengerType;
  protected $purchaseDetailsType = PurchaseDetails::class;
  protected $purchaseDetailsDataType = '';
  protected $rotatingBarcodeType = RotatingBarcode::class;
  protected $rotatingBarcodeDataType = '';
  protected $saveRestrictionsType = SaveRestrictions::class;
  protected $saveRestrictionsDataType = '';
  
  public $smartTapRedemptionValue;
  
  public $state;
  protected $textModulesDataType = TextModuleData::class;
  protected $textModulesDataDataType = 'array';
  protected $ticketLegType = TicketLeg::class;
  protected $ticketLegDataType = '';
  protected $ticketLegsType = TicketLeg::class;
  protected $ticketLegsDataType = 'array';
  
  public $ticketNumber;
  protected $ticketRestrictionsType = TicketRestrictions::class;
  protected $ticketRestrictionsDataType = '';
  
  public $ticketStatus;
  
  public $tripId;
  
  public $tripType;
  protected $validTimeIntervalType = TimeInterval::class;
  protected $validTimeIntervalDataType = '';
  protected $valueAddedModuleDataType = ValueAddedModuleData::class;
  protected $valueAddedModuleDataDataType = 'array';
  
  public $version;

  
  public function setActivationStatus(ActivationStatus $activationStatus)
  {
    $this->activationStatus = $activationStatus;
  }
  
  public function getActivationStatus()
  {
    return $this->activationStatus;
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
  
  public function setClassReference(TransitClass $classReference)
  {
    $this->classReference = $classReference;
  }
  
  public function getClassReference()
  {
    return $this->classReference;
  }
  
  public function setConcessionCategory($concessionCategory)
  {
    $this->concessionCategory = $concessionCategory;
  }
  
  public function getConcessionCategory()
  {
    return $this->concessionCategory;
  }
  
  public function setCustomConcessionCategory(LocalizedString $customConcessionCategory)
  {
    $this->customConcessionCategory = $customConcessionCategory;
  }
  
  public function getCustomConcessionCategory()
  {
    return $this->customConcessionCategory;
  }
  
  public function setCustomTicketStatus(LocalizedString $customTicketStatus)
  {
    $this->customTicketStatus = $customTicketStatus;
  }
  
  public function getCustomTicketStatus()
  {
    return $this->customTicketStatus;
  }
  
  public function setDeviceContext(DeviceContext $deviceContext)
  {
    $this->deviceContext = $deviceContext;
  }
  
  public function getDeviceContext()
  {
    return $this->deviceContext;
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
  
  public function setHexBackgroundColor($hexBackgroundColor)
  {
    $this->hexBackgroundColor = $hexBackgroundColor;
  }
  
  public function getHexBackgroundColor()
  {
    return $this->hexBackgroundColor;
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
  
  public function setLinkedObjectIds($linkedObjectIds)
  {
    $this->linkedObjectIds = $linkedObjectIds;
  }
  
  public function getLinkedObjectIds()
  {
    return $this->linkedObjectIds;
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
  
  public function setPassengerNames($passengerNames)
  {
    $this->passengerNames = $passengerNames;
  }
  
  public function getPassengerNames()
  {
    return $this->passengerNames;
  }
  
  public function setPassengerType($passengerType)
  {
    $this->passengerType = $passengerType;
  }
  
  public function getPassengerType()
  {
    return $this->passengerType;
  }
  
  public function setPurchaseDetails(PurchaseDetails $purchaseDetails)
  {
    $this->purchaseDetails = $purchaseDetails;
  }
  
  public function getPurchaseDetails()
  {
    return $this->purchaseDetails;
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
  
  public function setTicketLeg(TicketLeg $ticketLeg)
  {
    $this->ticketLeg = $ticketLeg;
  }
  
  public function getTicketLeg()
  {
    return $this->ticketLeg;
  }
  
  public function setTicketLegs($ticketLegs)
  {
    $this->ticketLegs = $ticketLegs;
  }
  
  public function getTicketLegs()
  {
    return $this->ticketLegs;
  }
  
  public function setTicketNumber($ticketNumber)
  {
    $this->ticketNumber = $ticketNumber;
  }
  
  public function getTicketNumber()
  {
    return $this->ticketNumber;
  }
  
  public function setTicketRestrictions(TicketRestrictions $ticketRestrictions)
  {
    $this->ticketRestrictions = $ticketRestrictions;
  }
  
  public function getTicketRestrictions()
  {
    return $this->ticketRestrictions;
  }
  
  public function setTicketStatus($ticketStatus)
  {
    $this->ticketStatus = $ticketStatus;
  }
  
  public function getTicketStatus()
  {
    return $this->ticketStatus;
  }
  
  public function setTripId($tripId)
  {
    $this->tripId = $tripId;
  }
  
  public function getTripId()
  {
    return $this->tripId;
  }
  
  public function setTripType($tripType)
  {
    $this->tripType = $tripType;
  }
  
  public function getTripType()
  {
    return $this->tripType;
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


class_alias(TransitObject::class, 'Google_Service_Walletobjects_TransitObject');
