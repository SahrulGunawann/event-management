<?php


namespace Google\Service\Dfareporting;

class CreativeRotation extends \Google\Collection
{
  
  public const TYPE_CREATIVE_ROTATION_TYPE_SEQUENTIAL = 'CREATIVE_ROTATION_TYPE_SEQUENTIAL';
  
  public const TYPE_CREATIVE_ROTATION_TYPE_RANDOM = 'CREATIVE_ROTATION_TYPE_RANDOM';
  
  public const WEIGHT_CALCULATION_STRATEGY_WEIGHT_STRATEGY_EQUAL = 'WEIGHT_STRATEGY_EQUAL';
  
  public const WEIGHT_CALCULATION_STRATEGY_WEIGHT_STRATEGY_CUSTOM = 'WEIGHT_STRATEGY_CUSTOM';
  
  public const WEIGHT_CALCULATION_STRATEGY_WEIGHT_STRATEGY_HIGHEST_CTR = 'WEIGHT_STRATEGY_HIGHEST_CTR';
  
  public const WEIGHT_CALCULATION_STRATEGY_WEIGHT_STRATEGY_OPTIMIZED = 'WEIGHT_STRATEGY_OPTIMIZED';
  protected $collection_key = 'creativeAssignments';
  protected $creativeAssignmentsType = CreativeAssignment::class;
  protected $creativeAssignmentsDataType = 'array';
  
  public $creativeOptimizationConfigurationId;
  
  public $type;
  
  public $weightCalculationStrategy;

  
  public function setCreativeAssignments($creativeAssignments)
  {
    $this->creativeAssignments = $creativeAssignments;
  }
  
  public function getCreativeAssignments()
  {
    return $this->creativeAssignments;
  }
  
  public function setCreativeOptimizationConfigurationId($creativeOptimizationConfigurationId)
  {
    $this->creativeOptimizationConfigurationId = $creativeOptimizationConfigurationId;
  }
  
  public function getCreativeOptimizationConfigurationId()
  {
    return $this->creativeOptimizationConfigurationId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWeightCalculationStrategy($weightCalculationStrategy)
  {
    $this->weightCalculationStrategy = $weightCalculationStrategy;
  }
  
  public function getWeightCalculationStrategy()
  {
    return $this->weightCalculationStrategy;
  }
}


class_alias(CreativeRotation::class, 'Google_Service_Dfareporting_CreativeRotation');
