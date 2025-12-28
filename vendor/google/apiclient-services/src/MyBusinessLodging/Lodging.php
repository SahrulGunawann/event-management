<?php


namespace Google\Service\MyBusinessLodging;

class Lodging extends \Google\Collection
{
  protected $collection_key = 'guestUnits';
  protected $accessibilityType = Accessibility::class;
  protected $accessibilityDataType = '';
  protected $activitiesType = Activities::class;
  protected $activitiesDataType = '';
  protected $allUnitsType = GuestUnitFeatures::class;
  protected $allUnitsDataType = '';
  protected $businessType = Business::class;
  protected $businessDataType = '';
  protected $commonLivingAreaType = LivingArea::class;
  protected $commonLivingAreaDataType = '';
  protected $connectivityType = Connectivity::class;
  protected $connectivityDataType = '';
  protected $familiesType = Families::class;
  protected $familiesDataType = '';
  protected $foodAndDrinkType = FoodAndDrink::class;
  protected $foodAndDrinkDataType = '';
  protected $guestUnitsType = GuestUnitType::class;
  protected $guestUnitsDataType = 'array';
  protected $healthAndSafetyType = HealthAndSafety::class;
  protected $healthAndSafetyDataType = '';
  protected $housekeepingType = Housekeeping::class;
  protected $housekeepingDataType = '';
  protected $metadataType = LodgingMetadata::class;
  protected $metadataDataType = '';
  
  public $name;
  protected $parkingType = Parking::class;
  protected $parkingDataType = '';
  protected $petsType = Pets::class;
  protected $petsDataType = '';
  protected $policiesType = Policies::class;
  protected $policiesDataType = '';
  protected $poolsType = Pools::class;
  protected $poolsDataType = '';
  protected $propertyType = Property::class;
  protected $propertyDataType = '';
  protected $servicesType = Services::class;
  protected $servicesDataType = '';
  protected $someUnitsType = GuestUnitFeatures::class;
  protected $someUnitsDataType = '';
  protected $sustainabilityType = Sustainability::class;
  protected $sustainabilityDataType = '';
  protected $transportationType = Transportation::class;
  protected $transportationDataType = '';
  protected $wellnessType = Wellness::class;
  protected $wellnessDataType = '';

  
  public function setAccessibility(Accessibility $accessibility)
  {
    $this->accessibility = $accessibility;
  }
  
  public function getAccessibility()
  {
    return $this->accessibility;
  }
  
  public function setActivities(Activities $activities)
  {
    $this->activities = $activities;
  }
  
  public function getActivities()
  {
    return $this->activities;
  }
  
  public function setAllUnits(GuestUnitFeatures $allUnits)
  {
    $this->allUnits = $allUnits;
  }
  
  public function getAllUnits()
  {
    return $this->allUnits;
  }
  
  public function setBusiness(Business $business)
  {
    $this->business = $business;
  }
  
  public function getBusiness()
  {
    return $this->business;
  }
  
  public function setCommonLivingArea(LivingArea $commonLivingArea)
  {
    $this->commonLivingArea = $commonLivingArea;
  }
  
  public function getCommonLivingArea()
  {
    return $this->commonLivingArea;
  }
  
  public function setConnectivity(Connectivity $connectivity)
  {
    $this->connectivity = $connectivity;
  }
  
  public function getConnectivity()
  {
    return $this->connectivity;
  }
  
  public function setFamilies(Families $families)
  {
    $this->families = $families;
  }
  
  public function getFamilies()
  {
    return $this->families;
  }
  
  public function setFoodAndDrink(FoodAndDrink $foodAndDrink)
  {
    $this->foodAndDrink = $foodAndDrink;
  }
  
  public function getFoodAndDrink()
  {
    return $this->foodAndDrink;
  }
  
  public function setGuestUnits($guestUnits)
  {
    $this->guestUnits = $guestUnits;
  }
  
  public function getGuestUnits()
  {
    return $this->guestUnits;
  }
  
  public function setHealthAndSafety(HealthAndSafety $healthAndSafety)
  {
    $this->healthAndSafety = $healthAndSafety;
  }
  
  public function getHealthAndSafety()
  {
    return $this->healthAndSafety;
  }
  
  public function setHousekeeping(Housekeeping $housekeeping)
  {
    $this->housekeeping = $housekeeping;
  }
  
  public function getHousekeeping()
  {
    return $this->housekeeping;
  }
  
  public function setMetadata(LodgingMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParking(Parking $parking)
  {
    $this->parking = $parking;
  }
  
  public function getParking()
  {
    return $this->parking;
  }
  
  public function setPets(Pets $pets)
  {
    $this->pets = $pets;
  }
  
  public function getPets()
  {
    return $this->pets;
  }
  
  public function setPolicies(Policies $policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
  
  public function setPools(Pools $pools)
  {
    $this->pools = $pools;
  }
  
  public function getPools()
  {
    return $this->pools;
  }
  
  public function setProperty(Property $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setServices(Services $services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
  
  public function setSomeUnits(GuestUnitFeatures $someUnits)
  {
    $this->someUnits = $someUnits;
  }
  
  public function getSomeUnits()
  {
    return $this->someUnits;
  }
  
  public function setSustainability(Sustainability $sustainability)
  {
    $this->sustainability = $sustainability;
  }
  
  public function getSustainability()
  {
    return $this->sustainability;
  }
  
  public function setTransportation(Transportation $transportation)
  {
    $this->transportation = $transportation;
  }
  
  public function getTransportation()
  {
    return $this->transportation;
  }
  
  public function setWellness(Wellness $wellness)
  {
    $this->wellness = $wellness;
  }
  
  public function getWellness()
  {
    return $this->wellness;
  }
}


class_alias(Lodging::class, 'Google_Service_MyBusinessLodging_Lodging');
