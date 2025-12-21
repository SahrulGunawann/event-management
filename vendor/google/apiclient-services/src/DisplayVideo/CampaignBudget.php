<?php


namespace Google\Service\DisplayVideo;

class CampaignBudget extends \Google\Model
{
  
  public const BUDGET_UNIT_BUDGET_UNIT_UNSPECIFIED = 'BUDGET_UNIT_UNSPECIFIED';
  
  public const BUDGET_UNIT_BUDGET_UNIT_CURRENCY = 'BUDGET_UNIT_CURRENCY';
  
  public const BUDGET_UNIT_BUDGET_UNIT_IMPRESSIONS = 'BUDGET_UNIT_IMPRESSIONS';
  
  public const EXTERNAL_BUDGET_SOURCE_EXTERNAL_BUDGET_SOURCE_UNSPECIFIED = 'EXTERNAL_BUDGET_SOURCE_UNSPECIFIED';
  
  public const EXTERNAL_BUDGET_SOURCE_EXTERNAL_BUDGET_SOURCE_NONE = 'EXTERNAL_BUDGET_SOURCE_NONE';
  
  public const EXTERNAL_BUDGET_SOURCE_EXTERNAL_BUDGET_SOURCE_MEDIA_OCEAN = 'EXTERNAL_BUDGET_SOURCE_MEDIA_OCEAN';
  
  public $budgetAmountMicros;
  
  public $budgetId;
  
  public $budgetUnit;
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  
  public $displayName;
  
  public $externalBudgetId;
  
  public $externalBudgetSource;
  
  public $invoiceGroupingId;
  protected $prismaConfigType = PrismaConfig::class;
  protected $prismaConfigDataType = '';

  
  public function setBudgetAmountMicros($budgetAmountMicros)
  {
    $this->budgetAmountMicros = $budgetAmountMicros;
  }
  
  public function getBudgetAmountMicros()
  {
    return $this->budgetAmountMicros;
  }
  
  public function setBudgetId($budgetId)
  {
    $this->budgetId = $budgetId;
  }
  
  public function getBudgetId()
  {
    return $this->budgetId;
  }
  
  public function setBudgetUnit($budgetUnit)
  {
    $this->budgetUnit = $budgetUnit;
  }
  
  public function getBudgetUnit()
  {
    return $this->budgetUnit;
  }
  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExternalBudgetId($externalBudgetId)
  {
    $this->externalBudgetId = $externalBudgetId;
  }
  
  public function getExternalBudgetId()
  {
    return $this->externalBudgetId;
  }
  
  public function setExternalBudgetSource($externalBudgetSource)
  {
    $this->externalBudgetSource = $externalBudgetSource;
  }
  
  public function getExternalBudgetSource()
  {
    return $this->externalBudgetSource;
  }
  
  public function setInvoiceGroupingId($invoiceGroupingId)
  {
    $this->invoiceGroupingId = $invoiceGroupingId;
  }
  
  public function getInvoiceGroupingId()
  {
    return $this->invoiceGroupingId;
  }
  
  public function setPrismaConfig(PrismaConfig $prismaConfig)
  {
    $this->prismaConfig = $prismaConfig;
  }
  
  public function getPrismaConfig()
  {
    return $this->prismaConfig;
  }
}


class_alias(CampaignBudget::class, 'Google_Service_DisplayVideo_CampaignBudget');
