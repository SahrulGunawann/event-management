<?php


namespace Google\Service\ManufacturerCenter;

class Grocery extends \Google\Collection
{
  protected $collection_key = 'nutritionClaim';
  
  public $activeIngredients;
  
  public $alcoholByVolume;
  
  public $allergens;
  
  public $derivedNutritionClaim;
  
  public $directions;
  
  public $indications;
  
  public $ingredients;
  
  public $nutritionClaim;
  
  public $storageInstructions;

  
  public function setActiveIngredients($activeIngredients)
  {
    $this->activeIngredients = $activeIngredients;
  }
  
  public function getActiveIngredients()
  {
    return $this->activeIngredients;
  }
  public function setAlcoholByVolume($alcoholByVolume)
  {
    $this->alcoholByVolume = $alcoholByVolume;
  }
  public function getAlcoholByVolume()
  {
    return $this->alcoholByVolume;
  }
  
  public function setAllergens($allergens)
  {
    $this->allergens = $allergens;
  }
  
  public function getAllergens()
  {
    return $this->allergens;
  }
  
  public function setDerivedNutritionClaim($derivedNutritionClaim)
  {
    $this->derivedNutritionClaim = $derivedNutritionClaim;
  }
  
  public function getDerivedNutritionClaim()
  {
    return $this->derivedNutritionClaim;
  }
  
  public function setDirections($directions)
  {
    $this->directions = $directions;
  }
  
  public function getDirections()
  {
    return $this->directions;
  }
  
  public function setIndications($indications)
  {
    $this->indications = $indications;
  }
  
  public function getIndications()
  {
    return $this->indications;
  }
  
  public function setIngredients($ingredients)
  {
    $this->ingredients = $ingredients;
  }
  
  public function getIngredients()
  {
    return $this->ingredients;
  }
  
  public function setNutritionClaim($nutritionClaim)
  {
    $this->nutritionClaim = $nutritionClaim;
  }
  
  public function getNutritionClaim()
  {
    return $this->nutritionClaim;
  }
  
  public function setStorageInstructions($storageInstructions)
  {
    $this->storageInstructions = $storageInstructions;
  }
  
  public function getStorageInstructions()
  {
    return $this->storageInstructions;
  }
}


class_alias(Grocery::class, 'Google_Service_ManufacturerCenter_Grocery');
