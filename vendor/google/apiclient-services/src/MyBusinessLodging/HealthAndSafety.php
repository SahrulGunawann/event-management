<?php


namespace Google\Service\MyBusinessLodging;

class HealthAndSafety extends \Google\Model
{
  protected $enhancedCleaningType = EnhancedCleaning::class;
  protected $enhancedCleaningDataType = '';
  protected $increasedFoodSafetyType = IncreasedFoodSafety::class;
  protected $increasedFoodSafetyDataType = '';
  protected $minimizedContactType = MinimizedContact::class;
  protected $minimizedContactDataType = '';
  protected $personalProtectionType = PersonalProtection::class;
  protected $personalProtectionDataType = '';
  protected $physicalDistancingType = PhysicalDistancing::class;
  protected $physicalDistancingDataType = '';

  
  public function setEnhancedCleaning(EnhancedCleaning $enhancedCleaning)
  {
    $this->enhancedCleaning = $enhancedCleaning;
  }
  
  public function getEnhancedCleaning()
  {
    return $this->enhancedCleaning;
  }
  
  public function setIncreasedFoodSafety(IncreasedFoodSafety $increasedFoodSafety)
  {
    $this->increasedFoodSafety = $increasedFoodSafety;
  }
  
  public function getIncreasedFoodSafety()
  {
    return $this->increasedFoodSafety;
  }
  
  public function setMinimizedContact(MinimizedContact $minimizedContact)
  {
    $this->minimizedContact = $minimizedContact;
  }
  
  public function getMinimizedContact()
  {
    return $this->minimizedContact;
  }
  
  public function setPersonalProtection(PersonalProtection $personalProtection)
  {
    $this->personalProtection = $personalProtection;
  }
  
  public function getPersonalProtection()
  {
    return $this->personalProtection;
  }
  
  public function setPhysicalDistancing(PhysicalDistancing $physicalDistancing)
  {
    $this->physicalDistancing = $physicalDistancing;
  }
  
  public function getPhysicalDistancing()
  {
    return $this->physicalDistancing;
  }
}


class_alias(HealthAndSafety::class, 'Google_Service_MyBusinessLodging_HealthAndSafety');
