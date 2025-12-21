<?php


namespace Google\Service\Networkconnectivity;

class AllocationOptions extends \Google\Model
{
  
  public const ALLOCATION_STRATEGY_ALLOCATION_STRATEGY_UNSPECIFIED = 'ALLOCATION_STRATEGY_UNSPECIFIED';
  
  public const ALLOCATION_STRATEGY_RANDOM = 'RANDOM';
  
  public const ALLOCATION_STRATEGY_FIRST_AVAILABLE = 'FIRST_AVAILABLE';
  
  public const ALLOCATION_STRATEGY_RANDOM_FIRST_N_AVAILABLE = 'RANDOM_FIRST_N_AVAILABLE';
  
  public const ALLOCATION_STRATEGY_FIRST_SMALLEST_FITTING = 'FIRST_SMALLEST_FITTING';
  
  public $allocationStrategy;
  
  public $firstAvailableRangesLookupSize;

  
  public function setAllocationStrategy($allocationStrategy)
  {
    $this->allocationStrategy = $allocationStrategy;
  }
  
  public function getAllocationStrategy()
  {
    return $this->allocationStrategy;
  }
  
  public function setFirstAvailableRangesLookupSize($firstAvailableRangesLookupSize)
  {
    $this->firstAvailableRangesLookupSize = $firstAvailableRangesLookupSize;
  }
  
  public function getFirstAvailableRangesLookupSize()
  {
    return $this->firstAvailableRangesLookupSize;
  }
}


class_alias(AllocationOptions::class, 'Google_Service_Networkconnectivity_AllocationOptions');
