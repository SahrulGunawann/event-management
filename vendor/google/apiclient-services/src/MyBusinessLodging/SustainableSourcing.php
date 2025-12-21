<?php


namespace Google\Service\MyBusinessLodging;

class SustainableSourcing extends \Google\Model
{
  
  public const ECO_FRIENDLY_TOILETRIES_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ECO_FRIENDLY_TOILETRIES_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ECO_FRIENDLY_TOILETRIES_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ECO_FRIENDLY_TOILETRIES_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const LOCALLY_SOURCED_FOOD_AND_BEVERAGES_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const LOCALLY_SOURCED_FOOD_AND_BEVERAGES_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const LOCALLY_SOURCED_FOOD_AND_BEVERAGES_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const LOCALLY_SOURCED_FOOD_AND_BEVERAGES_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ORGANIC_CAGE_FREE_EGGS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ORGANIC_CAGE_FREE_EGGS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ORGANIC_CAGE_FREE_EGGS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ORGANIC_CAGE_FREE_EGGS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ORGANIC_FOOD_AND_BEVERAGES_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ORGANIC_FOOD_AND_BEVERAGES_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ORGANIC_FOOD_AND_BEVERAGES_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ORGANIC_FOOD_AND_BEVERAGES_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const RESPONSIBLE_PURCHASING_POLICY_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const RESPONSIBLE_PURCHASING_POLICY_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const RESPONSIBLE_PURCHASING_POLICY_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const RESPONSIBLE_PURCHASING_POLICY_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const RESPONSIBLY_SOURCES_SEAFOOD_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const RESPONSIBLY_SOURCES_SEAFOOD_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const RESPONSIBLY_SOURCES_SEAFOOD_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const RESPONSIBLY_SOURCES_SEAFOOD_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const VEGAN_MEALS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const VEGAN_MEALS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const VEGAN_MEALS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const VEGAN_MEALS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const VEGETARIAN_MEALS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const VEGETARIAN_MEALS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const VEGETARIAN_MEALS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const VEGETARIAN_MEALS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $ecoFriendlyToiletries;
  
  public $ecoFriendlyToiletriesException;
  
  public $locallySourcedFoodAndBeverages;
  
  public $locallySourcedFoodAndBeveragesException;
  
  public $organicCageFreeEggs;
  
  public $organicCageFreeEggsException;
  
  public $organicFoodAndBeverages;
  
  public $organicFoodAndBeveragesException;
  
  public $responsiblePurchasingPolicy;
  
  public $responsiblePurchasingPolicyException;
  
  public $responsiblySourcesSeafood;
  
  public $responsiblySourcesSeafoodException;
  
  public $veganMeals;
  
  public $veganMealsException;
  
  public $vegetarianMeals;
  
  public $vegetarianMealsException;

  
  public function setEcoFriendlyToiletries($ecoFriendlyToiletries)
  {
    $this->ecoFriendlyToiletries = $ecoFriendlyToiletries;
  }
  
  public function getEcoFriendlyToiletries()
  {
    return $this->ecoFriendlyToiletries;
  }
  
  public function setEcoFriendlyToiletriesException($ecoFriendlyToiletriesException)
  {
    $this->ecoFriendlyToiletriesException = $ecoFriendlyToiletriesException;
  }
  
  public function getEcoFriendlyToiletriesException()
  {
    return $this->ecoFriendlyToiletriesException;
  }
  
  public function setLocallySourcedFoodAndBeverages($locallySourcedFoodAndBeverages)
  {
    $this->locallySourcedFoodAndBeverages = $locallySourcedFoodAndBeverages;
  }
  
  public function getLocallySourcedFoodAndBeverages()
  {
    return $this->locallySourcedFoodAndBeverages;
  }
  
  public function setLocallySourcedFoodAndBeveragesException($locallySourcedFoodAndBeveragesException)
  {
    $this->locallySourcedFoodAndBeveragesException = $locallySourcedFoodAndBeveragesException;
  }
  
  public function getLocallySourcedFoodAndBeveragesException()
  {
    return $this->locallySourcedFoodAndBeveragesException;
  }
  
  public function setOrganicCageFreeEggs($organicCageFreeEggs)
  {
    $this->organicCageFreeEggs = $organicCageFreeEggs;
  }
  
  public function getOrganicCageFreeEggs()
  {
    return $this->organicCageFreeEggs;
  }
  
  public function setOrganicCageFreeEggsException($organicCageFreeEggsException)
  {
    $this->organicCageFreeEggsException = $organicCageFreeEggsException;
  }
  
  public function getOrganicCageFreeEggsException()
  {
    return $this->organicCageFreeEggsException;
  }
  
  public function setOrganicFoodAndBeverages($organicFoodAndBeverages)
  {
    $this->organicFoodAndBeverages = $organicFoodAndBeverages;
  }
  
  public function getOrganicFoodAndBeverages()
  {
    return $this->organicFoodAndBeverages;
  }
  
  public function setOrganicFoodAndBeveragesException($organicFoodAndBeveragesException)
  {
    $this->organicFoodAndBeveragesException = $organicFoodAndBeveragesException;
  }
  
  public function getOrganicFoodAndBeveragesException()
  {
    return $this->organicFoodAndBeveragesException;
  }
  
  public function setResponsiblePurchasingPolicy($responsiblePurchasingPolicy)
  {
    $this->responsiblePurchasingPolicy = $responsiblePurchasingPolicy;
  }
  
  public function getResponsiblePurchasingPolicy()
  {
    return $this->responsiblePurchasingPolicy;
  }
  
  public function setResponsiblePurchasingPolicyException($responsiblePurchasingPolicyException)
  {
    $this->responsiblePurchasingPolicyException = $responsiblePurchasingPolicyException;
  }
  
  public function getResponsiblePurchasingPolicyException()
  {
    return $this->responsiblePurchasingPolicyException;
  }
  
  public function setResponsiblySourcesSeafood($responsiblySourcesSeafood)
  {
    $this->responsiblySourcesSeafood = $responsiblySourcesSeafood;
  }
  
  public function getResponsiblySourcesSeafood()
  {
    return $this->responsiblySourcesSeafood;
  }
  
  public function setResponsiblySourcesSeafoodException($responsiblySourcesSeafoodException)
  {
    $this->responsiblySourcesSeafoodException = $responsiblySourcesSeafoodException;
  }
  
  public function getResponsiblySourcesSeafoodException()
  {
    return $this->responsiblySourcesSeafoodException;
  }
  
  public function setVeganMeals($veganMeals)
  {
    $this->veganMeals = $veganMeals;
  }
  
  public function getVeganMeals()
  {
    return $this->veganMeals;
  }
  
  public function setVeganMealsException($veganMealsException)
  {
    $this->veganMealsException = $veganMealsException;
  }
  
  public function getVeganMealsException()
  {
    return $this->veganMealsException;
  }
  
  public function setVegetarianMeals($vegetarianMeals)
  {
    $this->vegetarianMeals = $vegetarianMeals;
  }
  
  public function getVegetarianMeals()
  {
    return $this->vegetarianMeals;
  }
  
  public function setVegetarianMealsException($vegetarianMealsException)
  {
    $this->vegetarianMealsException = $vegetarianMealsException;
  }
  
  public function getVegetarianMealsException()
  {
    return $this->vegetarianMealsException;
  }
}


class_alias(SustainableSourcing::class, 'Google_Service_MyBusinessLodging_SustainableSourcing');
