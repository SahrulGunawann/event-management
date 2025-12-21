<?php


namespace Google\Service\MyBusinessLodging;

class IncreasedFoodSafety extends \Google\Model
{
  
  public const DINING_AREAS_ADDITIONAL_SANITATION_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const DINING_AREAS_ADDITIONAL_SANITATION_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const DINING_AREAS_ADDITIONAL_SANITATION_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const DINING_AREAS_ADDITIONAL_SANITATION_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const DISPOSABLE_FLATWARE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const DISPOSABLE_FLATWARE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const DISPOSABLE_FLATWARE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const DISPOSABLE_FLATWARE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FOOD_PREPARATION_AND_SERVING_ADDITIONAL_SAFETY_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FOOD_PREPARATION_AND_SERVING_ADDITIONAL_SAFETY_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FOOD_PREPARATION_AND_SERVING_ADDITIONAL_SAFETY_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FOOD_PREPARATION_AND_SERVING_ADDITIONAL_SAFETY_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const INDIVIDUAL_PACKAGED_MEALS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const INDIVIDUAL_PACKAGED_MEALS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const INDIVIDUAL_PACKAGED_MEALS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const INDIVIDUAL_PACKAGED_MEALS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const SINGLE_USE_FOOD_MENUS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SINGLE_USE_FOOD_MENUS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SINGLE_USE_FOOD_MENUS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SINGLE_USE_FOOD_MENUS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $diningAreasAdditionalSanitation;
  
  public $diningAreasAdditionalSanitationException;
  
  public $disposableFlatware;
  
  public $disposableFlatwareException;
  
  public $foodPreparationAndServingAdditionalSafety;
  
  public $foodPreparationAndServingAdditionalSafetyException;
  
  public $individualPackagedMeals;
  
  public $individualPackagedMealsException;
  
  public $singleUseFoodMenus;
  
  public $singleUseFoodMenusException;

  
  public function setDiningAreasAdditionalSanitation($diningAreasAdditionalSanitation)
  {
    $this->diningAreasAdditionalSanitation = $diningAreasAdditionalSanitation;
  }
  
  public function getDiningAreasAdditionalSanitation()
  {
    return $this->diningAreasAdditionalSanitation;
  }
  
  public function setDiningAreasAdditionalSanitationException($diningAreasAdditionalSanitationException)
  {
    $this->diningAreasAdditionalSanitationException = $diningAreasAdditionalSanitationException;
  }
  
  public function getDiningAreasAdditionalSanitationException()
  {
    return $this->diningAreasAdditionalSanitationException;
  }
  
  public function setDisposableFlatware($disposableFlatware)
  {
    $this->disposableFlatware = $disposableFlatware;
  }
  
  public function getDisposableFlatware()
  {
    return $this->disposableFlatware;
  }
  
  public function setDisposableFlatwareException($disposableFlatwareException)
  {
    $this->disposableFlatwareException = $disposableFlatwareException;
  }
  
  public function getDisposableFlatwareException()
  {
    return $this->disposableFlatwareException;
  }
  
  public function setFoodPreparationAndServingAdditionalSafety($foodPreparationAndServingAdditionalSafety)
  {
    $this->foodPreparationAndServingAdditionalSafety = $foodPreparationAndServingAdditionalSafety;
  }
  
  public function getFoodPreparationAndServingAdditionalSafety()
  {
    return $this->foodPreparationAndServingAdditionalSafety;
  }
  
  public function setFoodPreparationAndServingAdditionalSafetyException($foodPreparationAndServingAdditionalSafetyException)
  {
    $this->foodPreparationAndServingAdditionalSafetyException = $foodPreparationAndServingAdditionalSafetyException;
  }
  
  public function getFoodPreparationAndServingAdditionalSafetyException()
  {
    return $this->foodPreparationAndServingAdditionalSafetyException;
  }
  
  public function setIndividualPackagedMeals($individualPackagedMeals)
  {
    $this->individualPackagedMeals = $individualPackagedMeals;
  }
  
  public function getIndividualPackagedMeals()
  {
    return $this->individualPackagedMeals;
  }
  
  public function setIndividualPackagedMealsException($individualPackagedMealsException)
  {
    $this->individualPackagedMealsException = $individualPackagedMealsException;
  }
  
  public function getIndividualPackagedMealsException()
  {
    return $this->individualPackagedMealsException;
  }
  
  public function setSingleUseFoodMenus($singleUseFoodMenus)
  {
    $this->singleUseFoodMenus = $singleUseFoodMenus;
  }
  
  public function getSingleUseFoodMenus()
  {
    return $this->singleUseFoodMenus;
  }
  
  public function setSingleUseFoodMenusException($singleUseFoodMenusException)
  {
    $this->singleUseFoodMenusException = $singleUseFoodMenusException;
  }
  
  public function getSingleUseFoodMenusException()
  {
    return $this->singleUseFoodMenusException;
  }
}


class_alias(IncreasedFoodSafety::class, 'Google_Service_MyBusinessLodging_IncreasedFoodSafety');
