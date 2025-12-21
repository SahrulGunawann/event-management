<?php


namespace Google\Service\CloudTalentSolution;

class CompensationEntry extends \Google\Model
{
  
  public const TYPE_COMPENSATION_TYPE_UNSPECIFIED = 'COMPENSATION_TYPE_UNSPECIFIED';
  
  public const TYPE_BASE = 'BASE';
  
  public const TYPE_BONUS = 'BONUS';
  
  public const TYPE_SIGNING_BONUS = 'SIGNING_BONUS';
  
  public const TYPE_EQUITY = 'EQUITY';
  
  public const TYPE_PROFIT_SHARING = 'PROFIT_SHARING';
  
  public const TYPE_COMMISSIONS = 'COMMISSIONS';
  
  public const TYPE_TIPS = 'TIPS';
  
  public const TYPE_OTHER_COMPENSATION_TYPE = 'OTHER_COMPENSATION_TYPE';
  
  public const UNIT_COMPENSATION_UNIT_UNSPECIFIED = 'COMPENSATION_UNIT_UNSPECIFIED';
  
  public const UNIT_HOURLY = 'HOURLY';
  
  public const UNIT_DAILY = 'DAILY';
  
  public const UNIT_WEEKLY = 'WEEKLY';
  
  public const UNIT_MONTHLY = 'MONTHLY';
  
  public const UNIT_YEARLY = 'YEARLY';
  
  public const UNIT_ONE_TIME = 'ONE_TIME';
  
  public const UNIT_OTHER_COMPENSATION_UNIT = 'OTHER_COMPENSATION_UNIT';
  protected $amountType = Money::class;
  protected $amountDataType = '';
  
  public $description;
  
  public $expectedUnitsPerYear;
  protected $rangeType = CompensationRange::class;
  protected $rangeDataType = '';
  
  public $type;
  
  public $unit;

  
  public function setAmount(Money $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  public function setExpectedUnitsPerYear($expectedUnitsPerYear)
  {
    $this->expectedUnitsPerYear = $expectedUnitsPerYear;
  }
  public function getExpectedUnitsPerYear()
  {
    return $this->expectedUnitsPerYear;
  }
  
  public function setRange(CompensationRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
}


class_alias(CompensationEntry::class, 'Google_Service_CloudTalentSolution_CompensationEntry');
