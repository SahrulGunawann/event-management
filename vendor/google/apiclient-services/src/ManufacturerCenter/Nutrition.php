<?php


namespace Google\Service\ManufacturerCenter;

class Nutrition extends \Google\Collection
{
  protected $collection_key = 'voluntaryNutritionFact';
  protected $addedSugarsType = FloatUnit::class;
  protected $addedSugarsDataType = '';
  
  public $addedSugarsDailyPercentage;
  protected $calciumType = FloatUnit::class;
  protected $calciumDataType = '';
  
  public $calciumDailyPercentage;
  protected $cholesterolType = FloatUnit::class;
  protected $cholesterolDataType = '';
  
  public $cholesterolDailyPercentage;
  protected $dietaryFiberType = FloatUnit::class;
  protected $dietaryFiberDataType = '';
  
  public $dietaryFiberDailyPercentage;
  protected $energyType = FloatUnit::class;
  protected $energyDataType = '';
  protected $energyFromFatType = FloatUnit::class;
  protected $energyFromFatDataType = '';
  
  public $folateDailyPercentage;
  protected $folateFolicAcidType = FloatUnit::class;
  protected $folateFolicAcidDataType = '';
  
  public $folateMcgDfe;
  protected $ironType = FloatUnit::class;
  protected $ironDataType = '';
  
  public $ironDailyPercentage;
  protected $monounsaturatedFatType = FloatUnit::class;
  protected $monounsaturatedFatDataType = '';
  
  public $nutritionFactMeasure;
  protected $polyolsType = FloatUnit::class;
  protected $polyolsDataType = '';
  protected $polyunsaturatedFatType = FloatUnit::class;
  protected $polyunsaturatedFatDataType = '';
  protected $potassiumType = FloatUnit::class;
  protected $potassiumDataType = '';
  
  public $potassiumDailyPercentage;
  
  public $preparedSizeDescription;
  protected $proteinType = FloatUnit::class;
  protected $proteinDataType = '';
  
  public $proteinDailyPercentage;
  protected $saturatedFatType = FloatUnit::class;
  protected $saturatedFatDataType = '';
  
  public $saturatedFatDailyPercentage;
  
  public $servingSizeDescription;
  protected $servingSizeMeasureType = FloatUnit::class;
  protected $servingSizeMeasureDataType = '';
  
  public $servingsPerContainer;
  protected $sodiumType = FloatUnit::class;
  protected $sodiumDataType = '';
  
  public $sodiumDailyPercentage;
  protected $starchType = FloatUnit::class;
  protected $starchDataType = '';
  protected $totalCarbohydrateType = FloatUnit::class;
  protected $totalCarbohydrateDataType = '';
  
  public $totalCarbohydrateDailyPercentage;
  protected $totalFatType = FloatUnit::class;
  protected $totalFatDataType = '';
  
  public $totalFatDailyPercentage;
  protected $totalSugarsType = FloatUnit::class;
  protected $totalSugarsDataType = '';
  
  public $totalSugarsDailyPercentage;
  protected $transFatType = FloatUnit::class;
  protected $transFatDataType = '';
  
  public $transFatDailyPercentage;
  protected $vitaminDType = FloatUnit::class;
  protected $vitaminDDataType = '';
  
  public $vitaminDDailyPercentage;
  protected $voluntaryNutritionFactType = VoluntaryNutritionFact::class;
  protected $voluntaryNutritionFactDataType = 'array';

  
  public function setAddedSugars(FloatUnit $addedSugars)
  {
    $this->addedSugars = $addedSugars;
  }
  
  public function getAddedSugars()
  {
    return $this->addedSugars;
  }
  public function setAddedSugarsDailyPercentage($addedSugarsDailyPercentage)
  {
    $this->addedSugarsDailyPercentage = $addedSugarsDailyPercentage;
  }
  public function getAddedSugarsDailyPercentage()
  {
    return $this->addedSugarsDailyPercentage;
  }
  
  public function setCalcium(FloatUnit $calcium)
  {
    $this->calcium = $calcium;
  }
  
  public function getCalcium()
  {
    return $this->calcium;
  }
  public function setCalciumDailyPercentage($calciumDailyPercentage)
  {
    $this->calciumDailyPercentage = $calciumDailyPercentage;
  }
  public function getCalciumDailyPercentage()
  {
    return $this->calciumDailyPercentage;
  }
  
  public function setCholesterol(FloatUnit $cholesterol)
  {
    $this->cholesterol = $cholesterol;
  }
  
  public function getCholesterol()
  {
    return $this->cholesterol;
  }
  public function setCholesterolDailyPercentage($cholesterolDailyPercentage)
  {
    $this->cholesterolDailyPercentage = $cholesterolDailyPercentage;
  }
  public function getCholesterolDailyPercentage()
  {
    return $this->cholesterolDailyPercentage;
  }
  
  public function setDietaryFiber(FloatUnit $dietaryFiber)
  {
    $this->dietaryFiber = $dietaryFiber;
  }
  
  public function getDietaryFiber()
  {
    return $this->dietaryFiber;
  }
  public function setDietaryFiberDailyPercentage($dietaryFiberDailyPercentage)
  {
    $this->dietaryFiberDailyPercentage = $dietaryFiberDailyPercentage;
  }
  public function getDietaryFiberDailyPercentage()
  {
    return $this->dietaryFiberDailyPercentage;
  }
  
  public function setEnergy(FloatUnit $energy)
  {
    $this->energy = $energy;
  }
  
  public function getEnergy()
  {
    return $this->energy;
  }
  
  public function setEnergyFromFat(FloatUnit $energyFromFat)
  {
    $this->energyFromFat = $energyFromFat;
  }
  
  public function getEnergyFromFat()
  {
    return $this->energyFromFat;
  }
  public function setFolateDailyPercentage($folateDailyPercentage)
  {
    $this->folateDailyPercentage = $folateDailyPercentage;
  }
  public function getFolateDailyPercentage()
  {
    return $this->folateDailyPercentage;
  }
  
  public function setFolateFolicAcid(FloatUnit $folateFolicAcid)
  {
    $this->folateFolicAcid = $folateFolicAcid;
  }
  
  public function getFolateFolicAcid()
  {
    return $this->folateFolicAcid;
  }
  public function setFolateMcgDfe($folateMcgDfe)
  {
    $this->folateMcgDfe = $folateMcgDfe;
  }
  public function getFolateMcgDfe()
  {
    return $this->folateMcgDfe;
  }
  
  public function setIron(FloatUnit $iron)
  {
    $this->iron = $iron;
  }
  
  public function getIron()
  {
    return $this->iron;
  }
  public function setIronDailyPercentage($ironDailyPercentage)
  {
    $this->ironDailyPercentage = $ironDailyPercentage;
  }
  public function getIronDailyPercentage()
  {
    return $this->ironDailyPercentage;
  }
  
  public function setMonounsaturatedFat(FloatUnit $monounsaturatedFat)
  {
    $this->monounsaturatedFat = $monounsaturatedFat;
  }
  
  public function getMonounsaturatedFat()
  {
    return $this->monounsaturatedFat;
  }
  
  public function setNutritionFactMeasure($nutritionFactMeasure)
  {
    $this->nutritionFactMeasure = $nutritionFactMeasure;
  }
  
  public function getNutritionFactMeasure()
  {
    return $this->nutritionFactMeasure;
  }
  
  public function setPolyols(FloatUnit $polyols)
  {
    $this->polyols = $polyols;
  }
  
  public function getPolyols()
  {
    return $this->polyols;
  }
  
  public function setPolyunsaturatedFat(FloatUnit $polyunsaturatedFat)
  {
    $this->polyunsaturatedFat = $polyunsaturatedFat;
  }
  
  public function getPolyunsaturatedFat()
  {
    return $this->polyunsaturatedFat;
  }
  
  public function setPotassium(FloatUnit $potassium)
  {
    $this->potassium = $potassium;
  }
  
  public function getPotassium()
  {
    return $this->potassium;
  }
  public function setPotassiumDailyPercentage($potassiumDailyPercentage)
  {
    $this->potassiumDailyPercentage = $potassiumDailyPercentage;
  }
  public function getPotassiumDailyPercentage()
  {
    return $this->potassiumDailyPercentage;
  }
  
  public function setPreparedSizeDescription($preparedSizeDescription)
  {
    $this->preparedSizeDescription = $preparedSizeDescription;
  }
  
  public function getPreparedSizeDescription()
  {
    return $this->preparedSizeDescription;
  }
  
  public function setProtein(FloatUnit $protein)
  {
    $this->protein = $protein;
  }
  
  public function getProtein()
  {
    return $this->protein;
  }
  public function setProteinDailyPercentage($proteinDailyPercentage)
  {
    $this->proteinDailyPercentage = $proteinDailyPercentage;
  }
  public function getProteinDailyPercentage()
  {
    return $this->proteinDailyPercentage;
  }
  
  public function setSaturatedFat(FloatUnit $saturatedFat)
  {
    $this->saturatedFat = $saturatedFat;
  }
  
  public function getSaturatedFat()
  {
    return $this->saturatedFat;
  }
  public function setSaturatedFatDailyPercentage($saturatedFatDailyPercentage)
  {
    $this->saturatedFatDailyPercentage = $saturatedFatDailyPercentage;
  }
  public function getSaturatedFatDailyPercentage()
  {
    return $this->saturatedFatDailyPercentage;
  }
  
  public function setServingSizeDescription($servingSizeDescription)
  {
    $this->servingSizeDescription = $servingSizeDescription;
  }
  
  public function getServingSizeDescription()
  {
    return $this->servingSizeDescription;
  }
  
  public function setServingSizeMeasure(FloatUnit $servingSizeMeasure)
  {
    $this->servingSizeMeasure = $servingSizeMeasure;
  }
  
  public function getServingSizeMeasure()
  {
    return $this->servingSizeMeasure;
  }
  
  public function setServingsPerContainer($servingsPerContainer)
  {
    $this->servingsPerContainer = $servingsPerContainer;
  }
  
  public function getServingsPerContainer()
  {
    return $this->servingsPerContainer;
  }
  
  public function setSodium(FloatUnit $sodium)
  {
    $this->sodium = $sodium;
  }
  
  public function getSodium()
  {
    return $this->sodium;
  }
  public function setSodiumDailyPercentage($sodiumDailyPercentage)
  {
    $this->sodiumDailyPercentage = $sodiumDailyPercentage;
  }
  public function getSodiumDailyPercentage()
  {
    return $this->sodiumDailyPercentage;
  }
  
  public function setStarch(FloatUnit $starch)
  {
    $this->starch = $starch;
  }
  
  public function getStarch()
  {
    return $this->starch;
  }
  
  public function setTotalCarbohydrate(FloatUnit $totalCarbohydrate)
  {
    $this->totalCarbohydrate = $totalCarbohydrate;
  }
  
  public function getTotalCarbohydrate()
  {
    return $this->totalCarbohydrate;
  }
  public function setTotalCarbohydrateDailyPercentage($totalCarbohydrateDailyPercentage)
  {
    $this->totalCarbohydrateDailyPercentage = $totalCarbohydrateDailyPercentage;
  }
  public function getTotalCarbohydrateDailyPercentage()
  {
    return $this->totalCarbohydrateDailyPercentage;
  }
  
  public function setTotalFat(FloatUnit $totalFat)
  {
    $this->totalFat = $totalFat;
  }
  
  public function getTotalFat()
  {
    return $this->totalFat;
  }
  public function setTotalFatDailyPercentage($totalFatDailyPercentage)
  {
    $this->totalFatDailyPercentage = $totalFatDailyPercentage;
  }
  public function getTotalFatDailyPercentage()
  {
    return $this->totalFatDailyPercentage;
  }
  
  public function setTotalSugars(FloatUnit $totalSugars)
  {
    $this->totalSugars = $totalSugars;
  }
  
  public function getTotalSugars()
  {
    return $this->totalSugars;
  }
  public function setTotalSugarsDailyPercentage($totalSugarsDailyPercentage)
  {
    $this->totalSugarsDailyPercentage = $totalSugarsDailyPercentage;
  }
  public function getTotalSugarsDailyPercentage()
  {
    return $this->totalSugarsDailyPercentage;
  }
  
  public function setTransFat(FloatUnit $transFat)
  {
    $this->transFat = $transFat;
  }
  
  public function getTransFat()
  {
    return $this->transFat;
  }
  public function setTransFatDailyPercentage($transFatDailyPercentage)
  {
    $this->transFatDailyPercentage = $transFatDailyPercentage;
  }
  public function getTransFatDailyPercentage()
  {
    return $this->transFatDailyPercentage;
  }
  
  public function setVitaminD(FloatUnit $vitaminD)
  {
    $this->vitaminD = $vitaminD;
  }
  
  public function getVitaminD()
  {
    return $this->vitaminD;
  }
  public function setVitaminDDailyPercentage($vitaminDDailyPercentage)
  {
    $this->vitaminDDailyPercentage = $vitaminDDailyPercentage;
  }
  public function getVitaminDDailyPercentage()
  {
    return $this->vitaminDDailyPercentage;
  }
  
  public function setVoluntaryNutritionFact($voluntaryNutritionFact)
  {
    $this->voluntaryNutritionFact = $voluntaryNutritionFact;
  }
  
  public function getVoluntaryNutritionFact()
  {
    return $this->voluntaryNutritionFact;
  }
}


class_alias(Nutrition::class, 'Google_Service_ManufacturerCenter_Nutrition');
