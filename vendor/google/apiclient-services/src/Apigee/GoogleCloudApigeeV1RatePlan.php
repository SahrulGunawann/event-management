<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RatePlan extends \Google\Collection
{
  
  public const BILLING_PERIOD_BILLING_PERIOD_UNSPECIFIED = 'BILLING_PERIOD_UNSPECIFIED';
  
  public const BILLING_PERIOD_WEEKLY = 'WEEKLY';
  
  public const BILLING_PERIOD_MONTHLY = 'MONTHLY';
  
  public const CONSUMPTION_PRICING_TYPE_CONSUMPTION_PRICING_TYPE_UNSPECIFIED = 'CONSUMPTION_PRICING_TYPE_UNSPECIFIED';
  
  public const CONSUMPTION_PRICING_TYPE_FIXED_PER_UNIT = 'FIXED_PER_UNIT';
  
  public const CONSUMPTION_PRICING_TYPE_BANDED = 'BANDED';
  
  public const CONSUMPTION_PRICING_TYPE_TIERED = 'TIERED';
  
  public const CONSUMPTION_PRICING_TYPE_STAIRSTEP = 'STAIRSTEP';
  
  public const PAYMENT_FUNDING_MODEL_PAYMENT_FUNDING_MODEL_UNSPECIFIED = 'PAYMENT_FUNDING_MODEL_UNSPECIFIED';
  
  public const PAYMENT_FUNDING_MODEL_PREPAID = 'PREPAID';
  
  public const PAYMENT_FUNDING_MODEL_POSTPAID = 'POSTPAID';
  
  public const REVENUE_SHARE_TYPE_REVENUE_SHARE_TYPE_UNSPECIFIED = 'REVENUE_SHARE_TYPE_UNSPECIFIED';
  
  public const REVENUE_SHARE_TYPE_FIXED = 'FIXED';
  
  public const REVENUE_SHARE_TYPE_VOLUME_BANDED = 'VOLUME_BANDED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_PUBLISHED = 'PUBLISHED';
  protected $collection_key = 'revenueShareRates';
  
  public $apiproduct;
  
  public $billingPeriod;
  protected $consumptionPricingRatesType = GoogleCloudApigeeV1RateRange::class;
  protected $consumptionPricingRatesDataType = 'array';
  
  public $consumptionPricingType;
  
  public $createdAt;
  
  public $currencyCode;
  
  public $description;
  
  public $displayName;
  
  public $endTime;
  
  public $fixedFeeFrequency;
  protected $fixedRecurringFeeType = GoogleTypeMoney::class;
  protected $fixedRecurringFeeDataType = '';
  
  public $lastModifiedAt;
  
  public $name;
  
  public $paymentFundingModel;
  protected $revenueShareRatesType = GoogleCloudApigeeV1RevenueShareRange::class;
  protected $revenueShareRatesDataType = 'array';
  
  public $revenueShareType;
  protected $setupFeeType = GoogleTypeMoney::class;
  protected $setupFeeDataType = '';
  
  public $startTime;
  
  public $state;

  
  public function setApiproduct($apiproduct)
  {
    $this->apiproduct = $apiproduct;
  }
  
  public function getApiproduct()
  {
    return $this->apiproduct;
  }
  
  public function setBillingPeriod($billingPeriod)
  {
    $this->billingPeriod = $billingPeriod;
  }
  
  public function getBillingPeriod()
  {
    return $this->billingPeriod;
  }
  
  public function setConsumptionPricingRates($consumptionPricingRates)
  {
    $this->consumptionPricingRates = $consumptionPricingRates;
  }
  
  public function getConsumptionPricingRates()
  {
    return $this->consumptionPricingRates;
  }
  
  public function setConsumptionPricingType($consumptionPricingType)
  {
    $this->consumptionPricingType = $consumptionPricingType;
  }
  
  public function getConsumptionPricingType()
  {
    return $this->consumptionPricingType;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFixedFeeFrequency($fixedFeeFrequency)
  {
    $this->fixedFeeFrequency = $fixedFeeFrequency;
  }
  
  public function getFixedFeeFrequency()
  {
    return $this->fixedFeeFrequency;
  }
  
  public function setFixedRecurringFee(GoogleTypeMoney $fixedRecurringFee)
  {
    $this->fixedRecurringFee = $fixedRecurringFee;
  }
  
  public function getFixedRecurringFee()
  {
    return $this->fixedRecurringFee;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPaymentFundingModel($paymentFundingModel)
  {
    $this->paymentFundingModel = $paymentFundingModel;
  }
  
  public function getPaymentFundingModel()
  {
    return $this->paymentFundingModel;
  }
  
  public function setRevenueShareRates($revenueShareRates)
  {
    $this->revenueShareRates = $revenueShareRates;
  }
  
  public function getRevenueShareRates()
  {
    return $this->revenueShareRates;
  }
  
  public function setRevenueShareType($revenueShareType)
  {
    $this->revenueShareType = $revenueShareType;
  }
  
  public function getRevenueShareType()
  {
    return $this->revenueShareType;
  }
  
  public function setSetupFee(GoogleTypeMoney $setupFee)
  {
    $this->setupFee = $setupFee;
  }
  
  public function getSetupFee()
  {
    return $this->setupFee;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudApigeeV1RatePlan::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RatePlan');
