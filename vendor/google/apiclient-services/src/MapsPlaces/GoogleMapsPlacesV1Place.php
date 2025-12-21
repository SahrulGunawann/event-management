<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1Place extends \Google\Collection
{
  
  public const BUSINESS_STATUS_BUSINESS_STATUS_UNSPECIFIED = 'BUSINESS_STATUS_UNSPECIFIED';
  
  public const BUSINESS_STATUS_OPERATIONAL = 'OPERATIONAL';
  
  public const BUSINESS_STATUS_CLOSED_TEMPORARILY = 'CLOSED_TEMPORARILY';
  
  public const BUSINESS_STATUS_CLOSED_PERMANENTLY = 'CLOSED_PERMANENTLY';
  
  public const PRICE_LEVEL_PRICE_LEVEL_UNSPECIFIED = 'PRICE_LEVEL_UNSPECIFIED';
  
  public const PRICE_LEVEL_PRICE_LEVEL_FREE = 'PRICE_LEVEL_FREE';
  
  public const PRICE_LEVEL_PRICE_LEVEL_INEXPENSIVE = 'PRICE_LEVEL_INEXPENSIVE';
  
  public const PRICE_LEVEL_PRICE_LEVEL_MODERATE = 'PRICE_LEVEL_MODERATE';
  
  public const PRICE_LEVEL_PRICE_LEVEL_EXPENSIVE = 'PRICE_LEVEL_EXPENSIVE';
  
  public const PRICE_LEVEL_PRICE_LEVEL_VERY_EXPENSIVE = 'PRICE_LEVEL_VERY_EXPENSIVE';
  protected $collection_key = 'types';
  protected $accessibilityOptionsType = GoogleMapsPlacesV1PlaceAccessibilityOptions::class;
  protected $accessibilityOptionsDataType = '';
  protected $addressComponentsType = GoogleMapsPlacesV1PlaceAddressComponent::class;
  protected $addressComponentsDataType = 'array';
  protected $addressDescriptorType = GoogleMapsPlacesV1AddressDescriptor::class;
  protected $addressDescriptorDataType = '';
  
  public $adrFormatAddress;
  
  public $allowsDogs;
  protected $attributionsType = GoogleMapsPlacesV1PlaceAttribution::class;
  protected $attributionsDataType = 'array';
  
  public $businessStatus;
  protected $consumerAlertType = GoogleMapsPlacesV1PlaceConsumerAlert::class;
  protected $consumerAlertDataType = '';
  protected $containingPlacesType = GoogleMapsPlacesV1PlaceContainingPlace::class;
  protected $containingPlacesDataType = 'array';
  
  public $curbsidePickup;
  protected $currentOpeningHoursType = GoogleMapsPlacesV1PlaceOpeningHours::class;
  protected $currentOpeningHoursDataType = '';
  protected $currentSecondaryOpeningHoursType = GoogleMapsPlacesV1PlaceOpeningHours::class;
  protected $currentSecondaryOpeningHoursDataType = 'array';
  
  public $delivery;
  
  public $dineIn;
  protected $displayNameType = GoogleTypeLocalizedText::class;
  protected $displayNameDataType = '';
  protected $editorialSummaryType = GoogleTypeLocalizedText::class;
  protected $editorialSummaryDataType = '';
  protected $evChargeAmenitySummaryType = GoogleMapsPlacesV1PlaceEvChargeAmenitySummary::class;
  protected $evChargeAmenitySummaryDataType = '';
  protected $evChargeOptionsType = GoogleMapsPlacesV1EVChargeOptions::class;
  protected $evChargeOptionsDataType = '';
  
  public $formattedAddress;
  protected $fuelOptionsType = GoogleMapsPlacesV1FuelOptions::class;
  protected $fuelOptionsDataType = '';
  protected $generativeSummaryType = GoogleMapsPlacesV1PlaceGenerativeSummary::class;
  protected $generativeSummaryDataType = '';
  
  public $goodForChildren;
  
  public $goodForGroups;
  
  public $goodForWatchingSports;
  protected $googleMapsLinksType = GoogleMapsPlacesV1PlaceGoogleMapsLinks::class;
  protected $googleMapsLinksDataType = '';
  
  public $googleMapsUri;
  
  public $iconBackgroundColor;
  
  public $iconMaskBaseUri;
  
  public $id;
  
  public $internationalPhoneNumber;
  
  public $liveMusic;
  protected $locationType = GoogleTypeLatLng::class;
  protected $locationDataType = '';
  
  public $menuForChildren;
  
  public $movedPlace;
  
  public $movedPlaceId;
  
  public $name;
  
  public $nationalPhoneNumber;
  protected $neighborhoodSummaryType = GoogleMapsPlacesV1PlaceNeighborhoodSummary::class;
  protected $neighborhoodSummaryDataType = '';
  
  public $outdoorSeating;
  protected $parkingOptionsType = GoogleMapsPlacesV1PlaceParkingOptions::class;
  protected $parkingOptionsDataType = '';
  protected $paymentOptionsType = GoogleMapsPlacesV1PlacePaymentOptions::class;
  protected $paymentOptionsDataType = '';
  protected $photosType = GoogleMapsPlacesV1Photo::class;
  protected $photosDataType = 'array';
  protected $plusCodeType = GoogleMapsPlacesV1PlacePlusCode::class;
  protected $plusCodeDataType = '';
  protected $postalAddressType = GoogleTypePostalAddress::class;
  protected $postalAddressDataType = '';
  
  public $priceLevel;
  protected $priceRangeType = GoogleMapsPlacesV1PriceRange::class;
  protected $priceRangeDataType = '';
  
  public $primaryType;
  protected $primaryTypeDisplayNameType = GoogleTypeLocalizedText::class;
  protected $primaryTypeDisplayNameDataType = '';
  
  public $pureServiceAreaBusiness;
  
  public $rating;
  protected $regularOpeningHoursType = GoogleMapsPlacesV1PlaceOpeningHours::class;
  protected $regularOpeningHoursDataType = '';
  protected $regularSecondaryOpeningHoursType = GoogleMapsPlacesV1PlaceOpeningHours::class;
  protected $regularSecondaryOpeningHoursDataType = 'array';
  
  public $reservable;
  
  public $restroom;
  protected $reviewSummaryType = GoogleMapsPlacesV1PlaceReviewSummary::class;
  protected $reviewSummaryDataType = '';
  protected $reviewsType = GoogleMapsPlacesV1Review::class;
  protected $reviewsDataType = 'array';
  
  public $servesBeer;
  
  public $servesBreakfast;
  
  public $servesBrunch;
  
  public $servesCocktails;
  
  public $servesCoffee;
  
  public $servesDessert;
  
  public $servesDinner;
  
  public $servesLunch;
  
  public $servesVegetarianFood;
  
  public $servesWine;
  
  public $shortFormattedAddress;
  protected $subDestinationsType = GoogleMapsPlacesV1PlaceSubDestination::class;
  protected $subDestinationsDataType = 'array';
  
  public $takeout;
  protected $timeZoneType = GoogleTypeTimeZone::class;
  protected $timeZoneDataType = '';
  
  public $types;
  
  public $userRatingCount;
  
  public $utcOffsetMinutes;
  protected $viewportType = GoogleGeoTypeViewport::class;
  protected $viewportDataType = '';
  
  public $websiteUri;

  
  public function setAccessibilityOptions(GoogleMapsPlacesV1PlaceAccessibilityOptions $accessibilityOptions)
  {
    $this->accessibilityOptions = $accessibilityOptions;
  }
  
  public function getAccessibilityOptions()
  {
    return $this->accessibilityOptions;
  }
  
  public function setAddressComponents($addressComponents)
  {
    $this->addressComponents = $addressComponents;
  }
  
  public function getAddressComponents()
  {
    return $this->addressComponents;
  }
  
  public function setAddressDescriptor(GoogleMapsPlacesV1AddressDescriptor $addressDescriptor)
  {
    $this->addressDescriptor = $addressDescriptor;
  }
  
  public function getAddressDescriptor()
  {
    return $this->addressDescriptor;
  }
  
  public function setAdrFormatAddress($adrFormatAddress)
  {
    $this->adrFormatAddress = $adrFormatAddress;
  }
  
  public function getAdrFormatAddress()
  {
    return $this->adrFormatAddress;
  }
  
  public function setAllowsDogs($allowsDogs)
  {
    $this->allowsDogs = $allowsDogs;
  }
  
  public function getAllowsDogs()
  {
    return $this->allowsDogs;
  }
  
  public function setAttributions($attributions)
  {
    $this->attributions = $attributions;
  }
  
  public function getAttributions()
  {
    return $this->attributions;
  }
  
  public function setBusinessStatus($businessStatus)
  {
    $this->businessStatus = $businessStatus;
  }
  
  public function getBusinessStatus()
  {
    return $this->businessStatus;
  }
  
  public function setConsumerAlert(GoogleMapsPlacesV1PlaceConsumerAlert $consumerAlert)
  {
    $this->consumerAlert = $consumerAlert;
  }
  
  public function getConsumerAlert()
  {
    return $this->consumerAlert;
  }
  
  public function setContainingPlaces($containingPlaces)
  {
    $this->containingPlaces = $containingPlaces;
  }
  
  public function getContainingPlaces()
  {
    return $this->containingPlaces;
  }
  
  public function setCurbsidePickup($curbsidePickup)
  {
    $this->curbsidePickup = $curbsidePickup;
  }
  
  public function getCurbsidePickup()
  {
    return $this->curbsidePickup;
  }
  
  public function setCurrentOpeningHours(GoogleMapsPlacesV1PlaceOpeningHours $currentOpeningHours)
  {
    $this->currentOpeningHours = $currentOpeningHours;
  }
  
  public function getCurrentOpeningHours()
  {
    return $this->currentOpeningHours;
  }
  
  public function setCurrentSecondaryOpeningHours($currentSecondaryOpeningHours)
  {
    $this->currentSecondaryOpeningHours = $currentSecondaryOpeningHours;
  }
  
  public function getCurrentSecondaryOpeningHours()
  {
    return $this->currentSecondaryOpeningHours;
  }
  
  public function setDelivery($delivery)
  {
    $this->delivery = $delivery;
  }
  
  public function getDelivery()
  {
    return $this->delivery;
  }
  
  public function setDineIn($dineIn)
  {
    $this->dineIn = $dineIn;
  }
  
  public function getDineIn()
  {
    return $this->dineIn;
  }
  
  public function setDisplayName(GoogleTypeLocalizedText $displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEditorialSummary(GoogleTypeLocalizedText $editorialSummary)
  {
    $this->editorialSummary = $editorialSummary;
  }
  
  public function getEditorialSummary()
  {
    return $this->editorialSummary;
  }
  
  public function setEvChargeAmenitySummary(GoogleMapsPlacesV1PlaceEvChargeAmenitySummary $evChargeAmenitySummary)
  {
    $this->evChargeAmenitySummary = $evChargeAmenitySummary;
  }
  
  public function getEvChargeAmenitySummary()
  {
    return $this->evChargeAmenitySummary;
  }
  
  public function setEvChargeOptions(GoogleMapsPlacesV1EVChargeOptions $evChargeOptions)
  {
    $this->evChargeOptions = $evChargeOptions;
  }
  
  public function getEvChargeOptions()
  {
    return $this->evChargeOptions;
  }
  
  public function setFormattedAddress($formattedAddress)
  {
    $this->formattedAddress = $formattedAddress;
  }
  
  public function getFormattedAddress()
  {
    return $this->formattedAddress;
  }
  
  public function setFuelOptions(GoogleMapsPlacesV1FuelOptions $fuelOptions)
  {
    $this->fuelOptions = $fuelOptions;
  }
  
  public function getFuelOptions()
  {
    return $this->fuelOptions;
  }
  
  public function setGenerativeSummary(GoogleMapsPlacesV1PlaceGenerativeSummary $generativeSummary)
  {
    $this->generativeSummary = $generativeSummary;
  }
  
  public function getGenerativeSummary()
  {
    return $this->generativeSummary;
  }
  
  public function setGoodForChildren($goodForChildren)
  {
    $this->goodForChildren = $goodForChildren;
  }
  
  public function getGoodForChildren()
  {
    return $this->goodForChildren;
  }
  
  public function setGoodForGroups($goodForGroups)
  {
    $this->goodForGroups = $goodForGroups;
  }
  
  public function getGoodForGroups()
  {
    return $this->goodForGroups;
  }
  
  public function setGoodForWatchingSports($goodForWatchingSports)
  {
    $this->goodForWatchingSports = $goodForWatchingSports;
  }
  
  public function getGoodForWatchingSports()
  {
    return $this->goodForWatchingSports;
  }
  
  public function setGoogleMapsLinks(GoogleMapsPlacesV1PlaceGoogleMapsLinks $googleMapsLinks)
  {
    $this->googleMapsLinks = $googleMapsLinks;
  }
  
  public function getGoogleMapsLinks()
  {
    return $this->googleMapsLinks;
  }
  
  public function setGoogleMapsUri($googleMapsUri)
  {
    $this->googleMapsUri = $googleMapsUri;
  }
  
  public function getGoogleMapsUri()
  {
    return $this->googleMapsUri;
  }
  
  public function setIconBackgroundColor($iconBackgroundColor)
  {
    $this->iconBackgroundColor = $iconBackgroundColor;
  }
  
  public function getIconBackgroundColor()
  {
    return $this->iconBackgroundColor;
  }
  
  public function setIconMaskBaseUri($iconMaskBaseUri)
  {
    $this->iconMaskBaseUri = $iconMaskBaseUri;
  }
  
  public function getIconMaskBaseUri()
  {
    return $this->iconMaskBaseUri;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInternationalPhoneNumber($internationalPhoneNumber)
  {
    $this->internationalPhoneNumber = $internationalPhoneNumber;
  }
  
  public function getInternationalPhoneNumber()
  {
    return $this->internationalPhoneNumber;
  }
  
  public function setLiveMusic($liveMusic)
  {
    $this->liveMusic = $liveMusic;
  }
  
  public function getLiveMusic()
  {
    return $this->liveMusic;
  }
  
  public function setLocation(GoogleTypeLatLng $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMenuForChildren($menuForChildren)
  {
    $this->menuForChildren = $menuForChildren;
  }
  
  public function getMenuForChildren()
  {
    return $this->menuForChildren;
  }
  
  public function setMovedPlace($movedPlace)
  {
    $this->movedPlace = $movedPlace;
  }
  
  public function getMovedPlace()
  {
    return $this->movedPlace;
  }
  
  public function setMovedPlaceId($movedPlaceId)
  {
    $this->movedPlaceId = $movedPlaceId;
  }
  
  public function getMovedPlaceId()
  {
    return $this->movedPlaceId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNationalPhoneNumber($nationalPhoneNumber)
  {
    $this->nationalPhoneNumber = $nationalPhoneNumber;
  }
  
  public function getNationalPhoneNumber()
  {
    return $this->nationalPhoneNumber;
  }
  
  public function setNeighborhoodSummary(GoogleMapsPlacesV1PlaceNeighborhoodSummary $neighborhoodSummary)
  {
    $this->neighborhoodSummary = $neighborhoodSummary;
  }
  
  public function getNeighborhoodSummary()
  {
    return $this->neighborhoodSummary;
  }
  
  public function setOutdoorSeating($outdoorSeating)
  {
    $this->outdoorSeating = $outdoorSeating;
  }
  
  public function getOutdoorSeating()
  {
    return $this->outdoorSeating;
  }
  
  public function setParkingOptions(GoogleMapsPlacesV1PlaceParkingOptions $parkingOptions)
  {
    $this->parkingOptions = $parkingOptions;
  }
  
  public function getParkingOptions()
  {
    return $this->parkingOptions;
  }
  
  public function setPaymentOptions(GoogleMapsPlacesV1PlacePaymentOptions $paymentOptions)
  {
    $this->paymentOptions = $paymentOptions;
  }
  
  public function getPaymentOptions()
  {
    return $this->paymentOptions;
  }
  
  public function setPhotos($photos)
  {
    $this->photos = $photos;
  }
  
  public function getPhotos()
  {
    return $this->photos;
  }
  
  public function setPlusCode(GoogleMapsPlacesV1PlacePlusCode $plusCode)
  {
    $this->plusCode = $plusCode;
  }
  
  public function getPlusCode()
  {
    return $this->plusCode;
  }
  
  public function setPostalAddress(GoogleTypePostalAddress $postalAddress)
  {
    $this->postalAddress = $postalAddress;
  }
  
  public function getPostalAddress()
  {
    return $this->postalAddress;
  }
  
  public function setPriceLevel($priceLevel)
  {
    $this->priceLevel = $priceLevel;
  }
  
  public function getPriceLevel()
  {
    return $this->priceLevel;
  }
  
  public function setPriceRange(GoogleMapsPlacesV1PriceRange $priceRange)
  {
    $this->priceRange = $priceRange;
  }
  
  public function getPriceRange()
  {
    return $this->priceRange;
  }
  
  public function setPrimaryType($primaryType)
  {
    $this->primaryType = $primaryType;
  }
  
  public function getPrimaryType()
  {
    return $this->primaryType;
  }
  
  public function setPrimaryTypeDisplayName(GoogleTypeLocalizedText $primaryTypeDisplayName)
  {
    $this->primaryTypeDisplayName = $primaryTypeDisplayName;
  }
  
  public function getPrimaryTypeDisplayName()
  {
    return $this->primaryTypeDisplayName;
  }
  
  public function setPureServiceAreaBusiness($pureServiceAreaBusiness)
  {
    $this->pureServiceAreaBusiness = $pureServiceAreaBusiness;
  }
  
  public function getPureServiceAreaBusiness()
  {
    return $this->pureServiceAreaBusiness;
  }
  public function setRating($rating)
  {
    $this->rating = $rating;
  }
  public function getRating()
  {
    return $this->rating;
  }
  
  public function setRegularOpeningHours(GoogleMapsPlacesV1PlaceOpeningHours $regularOpeningHours)
  {
    $this->regularOpeningHours = $regularOpeningHours;
  }
  
  public function getRegularOpeningHours()
  {
    return $this->regularOpeningHours;
  }
  
  public function setRegularSecondaryOpeningHours($regularSecondaryOpeningHours)
  {
    $this->regularSecondaryOpeningHours = $regularSecondaryOpeningHours;
  }
  
  public function getRegularSecondaryOpeningHours()
  {
    return $this->regularSecondaryOpeningHours;
  }
  
  public function setReservable($reservable)
  {
    $this->reservable = $reservable;
  }
  
  public function getReservable()
  {
    return $this->reservable;
  }
  
  public function setRestroom($restroom)
  {
    $this->restroom = $restroom;
  }
  
  public function getRestroom()
  {
    return $this->restroom;
  }
  
  public function setReviewSummary(GoogleMapsPlacesV1PlaceReviewSummary $reviewSummary)
  {
    $this->reviewSummary = $reviewSummary;
  }
  
  public function getReviewSummary()
  {
    return $this->reviewSummary;
  }
  
  public function setReviews($reviews)
  {
    $this->reviews = $reviews;
  }
  
  public function getReviews()
  {
    return $this->reviews;
  }
  
  public function setServesBeer($servesBeer)
  {
    $this->servesBeer = $servesBeer;
  }
  
  public function getServesBeer()
  {
    return $this->servesBeer;
  }
  
  public function setServesBreakfast($servesBreakfast)
  {
    $this->servesBreakfast = $servesBreakfast;
  }
  
  public function getServesBreakfast()
  {
    return $this->servesBreakfast;
  }
  
  public function setServesBrunch($servesBrunch)
  {
    $this->servesBrunch = $servesBrunch;
  }
  
  public function getServesBrunch()
  {
    return $this->servesBrunch;
  }
  
  public function setServesCocktails($servesCocktails)
  {
    $this->servesCocktails = $servesCocktails;
  }
  
  public function getServesCocktails()
  {
    return $this->servesCocktails;
  }
  
  public function setServesCoffee($servesCoffee)
  {
    $this->servesCoffee = $servesCoffee;
  }
  
  public function getServesCoffee()
  {
    return $this->servesCoffee;
  }
  
  public function setServesDessert($servesDessert)
  {
    $this->servesDessert = $servesDessert;
  }
  
  public function getServesDessert()
  {
    return $this->servesDessert;
  }
  
  public function setServesDinner($servesDinner)
  {
    $this->servesDinner = $servesDinner;
  }
  
  public function getServesDinner()
  {
    return $this->servesDinner;
  }
  
  public function setServesLunch($servesLunch)
  {
    $this->servesLunch = $servesLunch;
  }
  
  public function getServesLunch()
  {
    return $this->servesLunch;
  }
  
  public function setServesVegetarianFood($servesVegetarianFood)
  {
    $this->servesVegetarianFood = $servesVegetarianFood;
  }
  
  public function getServesVegetarianFood()
  {
    return $this->servesVegetarianFood;
  }
  
  public function setServesWine($servesWine)
  {
    $this->servesWine = $servesWine;
  }
  
  public function getServesWine()
  {
    return $this->servesWine;
  }
  
  public function setShortFormattedAddress($shortFormattedAddress)
  {
    $this->shortFormattedAddress = $shortFormattedAddress;
  }
  
  public function getShortFormattedAddress()
  {
    return $this->shortFormattedAddress;
  }
  
  public function setSubDestinations($subDestinations)
  {
    $this->subDestinations = $subDestinations;
  }
  
  public function getSubDestinations()
  {
    return $this->subDestinations;
  }
  
  public function setTakeout($takeout)
  {
    $this->takeout = $takeout;
  }
  
  public function getTakeout()
  {
    return $this->takeout;
  }
  
  public function setTimeZone(GoogleTypeTimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
  
  public function setUserRatingCount($userRatingCount)
  {
    $this->userRatingCount = $userRatingCount;
  }
  
  public function getUserRatingCount()
  {
    return $this->userRatingCount;
  }
  
  public function setUtcOffsetMinutes($utcOffsetMinutes)
  {
    $this->utcOffsetMinutes = $utcOffsetMinutes;
  }
  
  public function getUtcOffsetMinutes()
  {
    return $this->utcOffsetMinutes;
  }
  
  public function setViewport(GoogleGeoTypeViewport $viewport)
  {
    $this->viewport = $viewport;
  }
  
  public function getViewport()
  {
    return $this->viewport;
  }
  
  public function setWebsiteUri($websiteUri)
  {
    $this->websiteUri = $websiteUri;
  }
  
  public function getWebsiteUri()
  {
    return $this->websiteUri;
  }
}


class_alias(GoogleMapsPlacesV1Place::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1Place');
