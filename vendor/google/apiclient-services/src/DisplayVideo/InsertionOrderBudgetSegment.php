<?php


namespace Google\Service\DisplayVideo;

class InsertionOrderBudgetSegment extends \Google\Model
{
  
  public $budgetAmountMicros;
  
  public $campaignBudgetId;
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  
  public $description;

  
  public function setBudgetAmountMicros($budgetAmountMicros)
  {
    $this->budgetAmountMicros = $budgetAmountMicros;
  }
  
  public function getBudgetAmountMicros()
  {
    return $this->budgetAmountMicros;
  }
  
  public function setCampaignBudgetId($campaignBudgetId)
  {
    $this->campaignBudgetId = $campaignBudgetId;
  }
  
  public function getCampaignBudgetId()
  {
    return $this->campaignBudgetId;
  }
  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(InsertionOrderBudgetSegment::class, 'Google_Service_DisplayVideo_InsertionOrderBudgetSegment');
