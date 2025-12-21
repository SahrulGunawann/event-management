<?php


namespace Google\Service\DisplayVideo;

class InsertionOrder extends \Google\Collection
{
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public const INSERTION_ORDER_TYPE_INSERTION_ORDER_TYPE_UNSPECIFIED = 'INSERTION_ORDER_TYPE_UNSPECIFIED';
  
  public const INSERTION_ORDER_TYPE_RTB = 'RTB';
  
  public const INSERTION_ORDER_TYPE_OVER_THE_TOP = 'OVER_THE_TOP';
  
  public const OPTIMIZATION_OBJECTIVE_OPTIMIZATION_OBJECTIVE_UNSPECIFIED = 'OPTIMIZATION_OBJECTIVE_UNSPECIFIED';
  
  public const OPTIMIZATION_OBJECTIVE_CONVERSION = 'CONVERSION';
  
  public const OPTIMIZATION_OBJECTIVE_CLICK = 'CLICK';
  
  public const OPTIMIZATION_OBJECTIVE_BRAND_AWARENESS = 'BRAND_AWARENESS';
  
  public const OPTIMIZATION_OBJECTIVE_CUSTOM = 'CUSTOM';
  
  public const OPTIMIZATION_OBJECTIVE_NO_OBJECTIVE = 'NO_OBJECTIVE';
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_UNSPECIFIED = 'RESERVATION_TYPE_UNSPECIFIED';
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_NOT_GUARANTEED = 'RESERVATION_TYPE_NOT_GUARANTEED';
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_PROGRAMMATIC_GUARANTEED = 'RESERVATION_TYPE_PROGRAMMATIC_GUARANTEED';
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_TAG_GUARANTEED = 'RESERVATION_TYPE_TAG_GUARANTEED';
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_PETRA_VIRAL = 'RESERVATION_TYPE_PETRA_VIRAL';
  
  public const RESERVATION_TYPE_RESERVATION_TYPE_INSTANT_RESERVE = 'RESERVATION_TYPE_INSTANT_RESERVE';
  protected $collection_key = 'partnerCosts';
  
  public $advertiserId;
  protected $bidStrategyType = BiddingStrategy::class;
  protected $bidStrategyDataType = '';
  protected $budgetType = InsertionOrderBudget::class;
  protected $budgetDataType = '';
  
  public $campaignId;
  
  public $displayName;
  
  public $entityStatus;
  protected $frequencyCapType = FrequencyCap::class;
  protected $frequencyCapDataType = '';
  
  public $insertionOrderId;
  
  public $insertionOrderType;
  protected $integrationDetailsType = IntegrationDetails::class;
  protected $integrationDetailsDataType = '';
  protected $kpiType = Kpi::class;
  protected $kpiDataType = '';
  
  public $name;
  
  public $optimizationObjective;
  protected $pacingType = Pacing::class;
  protected $pacingDataType = '';
  protected $partnerCostsType = PartnerCost::class;
  protected $partnerCostsDataType = 'array';
  
  public $reservationType;
  
  public $updateTime;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setBidStrategy(BiddingStrategy $bidStrategy)
  {
    $this->bidStrategy = $bidStrategy;
  }
  
  public function getBidStrategy()
  {
    return $this->bidStrategy;
  }
  
  public function setBudget(InsertionOrderBudget $budget)
  {
    $this->budget = $budget;
  }
  
  public function getBudget()
  {
    return $this->budget;
  }
  
  public function setCampaignId($campaignId)
  {
    $this->campaignId = $campaignId;
  }
  
  public function getCampaignId()
  {
    return $this->campaignId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
  
  public function setFrequencyCap(FrequencyCap $frequencyCap)
  {
    $this->frequencyCap = $frequencyCap;
  }
  
  public function getFrequencyCap()
  {
    return $this->frequencyCap;
  }
  
  public function setInsertionOrderId($insertionOrderId)
  {
    $this->insertionOrderId = $insertionOrderId;
  }
  
  public function getInsertionOrderId()
  {
    return $this->insertionOrderId;
  }
  
  public function setInsertionOrderType($insertionOrderType)
  {
    $this->insertionOrderType = $insertionOrderType;
  }
  
  public function getInsertionOrderType()
  {
    return $this->insertionOrderType;
  }
  
  public function setIntegrationDetails(IntegrationDetails $integrationDetails)
  {
    $this->integrationDetails = $integrationDetails;
  }
  
  public function getIntegrationDetails()
  {
    return $this->integrationDetails;
  }
  
  public function setKpi(Kpi $kpi)
  {
    $this->kpi = $kpi;
  }
  
  public function getKpi()
  {
    return $this->kpi;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptimizationObjective($optimizationObjective)
  {
    $this->optimizationObjective = $optimizationObjective;
  }
  
  public function getOptimizationObjective()
  {
    return $this->optimizationObjective;
  }
  
  public function setPacing(Pacing $pacing)
  {
    $this->pacing = $pacing;
  }
  
  public function getPacing()
  {
    return $this->pacing;
  }
  
  public function setPartnerCosts($partnerCosts)
  {
    $this->partnerCosts = $partnerCosts;
  }
  
  public function getPartnerCosts()
  {
    return $this->partnerCosts;
  }
  
  public function setReservationType($reservationType)
  {
    $this->reservationType = $reservationType;
  }
  
  public function getReservationType()
  {
    return $this->reservationType;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(InsertionOrder::class, 'Google_Service_DisplayVideo_InsertionOrder');
