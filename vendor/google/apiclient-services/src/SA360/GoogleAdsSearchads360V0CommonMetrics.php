<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonMetrics extends \Google\Collection
{
  
  public const HISTORICAL_CREATIVE_QUALITY_SCORE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const HISTORICAL_CREATIVE_QUALITY_SCORE_UNKNOWN = 'UNKNOWN';
  
  public const HISTORICAL_CREATIVE_QUALITY_SCORE_BELOW_AVERAGE = 'BELOW_AVERAGE';
  
  public const HISTORICAL_CREATIVE_QUALITY_SCORE_AVERAGE = 'AVERAGE';
  
  public const HISTORICAL_CREATIVE_QUALITY_SCORE_ABOVE_AVERAGE = 'ABOVE_AVERAGE';
  
  public const HISTORICAL_LANDING_PAGE_QUALITY_SCORE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const HISTORICAL_LANDING_PAGE_QUALITY_SCORE_UNKNOWN = 'UNKNOWN';
  
  public const HISTORICAL_LANDING_PAGE_QUALITY_SCORE_BELOW_AVERAGE = 'BELOW_AVERAGE';
  
  public const HISTORICAL_LANDING_PAGE_QUALITY_SCORE_AVERAGE = 'AVERAGE';
  
  public const HISTORICAL_LANDING_PAGE_QUALITY_SCORE_ABOVE_AVERAGE = 'ABOVE_AVERAGE';
  
  public const HISTORICAL_SEARCH_PREDICTED_CTR_UNSPECIFIED = 'UNSPECIFIED';
  
  public const HISTORICAL_SEARCH_PREDICTED_CTR_UNKNOWN = 'UNKNOWN';
  
  public const HISTORICAL_SEARCH_PREDICTED_CTR_BELOW_AVERAGE = 'BELOW_AVERAGE';
  
  public const HISTORICAL_SEARCH_PREDICTED_CTR_AVERAGE = 'AVERAGE';
  
  public const HISTORICAL_SEARCH_PREDICTED_CTR_ABOVE_AVERAGE = 'ABOVE_AVERAGE';
  protected $collection_key = 'rawEventConversionMetrics';
  
  public $absoluteTopImpressionPercentage;
  
  public $allConversions;
  
  public $allConversionsByConversionDate;
  
  public $allConversionsFromClickToCall;
  
  public $allConversionsFromDirections;
  
  public $allConversionsFromInteractionsRate;
  
  public $allConversionsFromInteractionsValuePerInteraction;
  
  public $allConversionsFromMenu;
  
  public $allConversionsFromOrder;
  
  public $allConversionsFromOtherEngagement;
  
  public $allConversionsFromStoreVisit;
  
  public $allConversionsFromStoreWebsite;
  
  public $allConversionsValue;
  
  public $allConversionsValueByConversionDate;
  
  public $allConversionsValuePerCost;
  
  public $averageCartSize;
  
  public $averageCost;
  
  public $averageCpc;
  
  public $averageCpm;
  
  public $averageImpressionFrequencyPerUser;
  
  public $averageOrderValueMicros;
  
  public $averageQualityScore;
  
  public $clicks;
  
  public $clientAccountConversions;
  
  public $clientAccountConversionsValue;
  
  public $clientAccountCrossSellCostOfGoodsSoldMicros;
  
  public $clientAccountCrossSellGrossProfitMicros;
  
  public $clientAccountCrossSellRevenueMicros;
  
  public $clientAccountCrossSellUnitsSold;
  
  public $clientAccountLeadCostOfGoodsSoldMicros;
  
  public $clientAccountLeadGrossProfitMicros;
  
  public $clientAccountLeadRevenueMicros;
  
  public $clientAccountLeadUnitsSold;
  
  public $clientAccountViewThroughConversions;
  
  public $contentBudgetLostImpressionShare;
  
  public $contentImpressionShare;
  
  public $contentRankLostImpressionShare;
  protected $conversionCustomMetricsType = GoogleAdsSearchads360V0CommonValue::class;
  protected $conversionCustomMetricsDataType = 'array';
  
  public $conversions;
  
  public $conversionsByConversionDate;
  
  public $conversionsFromInteractionsRate;
  
  public $conversionsFromInteractionsValuePerInteraction;
  
  public $conversionsValue;
  
  public $conversionsValueByConversionDate;
  
  public $conversionsValuePerCost;
  
  public $costMicros;
  
  public $costOfGoodsSoldMicros;
  
  public $costPerAllConversions;
  
  public $costPerConversion;
  
  public $costPerCurrentModelAttributedConversion;
  
  public $crossDeviceConversions;
  
  public $crossDeviceConversionsByConversionDate;
  
  public $crossDeviceConversionsValue;
  
  public $crossDeviceConversionsValueByConversionDate;
  
  public $crossSellCostOfGoodsSoldMicros;
  
  public $crossSellGrossProfitMicros;
  
  public $crossSellRevenueMicros;
  
  public $crossSellUnitsSold;
  
  public $ctr;
  
  public $generalInvalidClickRate;
  
  public $generalInvalidClicks;
  
  public $grossProfitMargin;
  
  public $grossProfitMicros;
  
  public $historicalCreativeQualityScore;
  
  public $historicalLandingPageQualityScore;
  
  public $historicalQualityScore;
  
  public $historicalSearchPredictedCtr;
  
  public $impressions;
  
  public $interactionEventTypes;
  
  public $interactionRate;
  
  public $interactions;
  
  public $invalidClickRate;
  
  public $invalidClicks;
  
  public $leadCostOfGoodsSoldMicros;
  
  public $leadGrossProfitMicros;
  
  public $leadRevenueMicros;
  
  public $leadUnitsSold;
  
  public $mobileFriendlyClicksPercentage;
  
  public $orders;
  protected $rawEventConversionMetricsType = GoogleAdsSearchads360V0CommonValue::class;
  protected $rawEventConversionMetricsDataType = 'array';
  
  public $revenueMicros;
  
  public $searchAbsoluteTopImpressionShare;
  
  public $searchBudgetLostAbsoluteTopImpressionShare;
  
  public $searchBudgetLostImpressionShare;
  
  public $searchBudgetLostTopImpressionShare;
  
  public $searchClickShare;
  
  public $searchExactMatchImpressionShare;
  
  public $searchImpressionShare;
  
  public $searchRankLostAbsoluteTopImpressionShare;
  
  public $searchRankLostImpressionShare;
  
  public $searchRankLostTopImpressionShare;
  
  public $searchTopImpressionShare;
  
  public $topImpressionPercentage;
  
  public $uniqueUsers;
  
  public $unitsSold;
  
  public $valuePerAllConversions;
  
  public $valuePerAllConversionsByConversionDate;
  
  public $valuePerConversion;
  
  public $valuePerConversionsByConversionDate;
  
  public $visits;

  public function setAbsoluteTopImpressionPercentage($absoluteTopImpressionPercentage)
  {
    $this->absoluteTopImpressionPercentage = $absoluteTopImpressionPercentage;
  }
  public function getAbsoluteTopImpressionPercentage()
  {
    return $this->absoluteTopImpressionPercentage;
  }
  public function setAllConversions($allConversions)
  {
    $this->allConversions = $allConversions;
  }
  public function getAllConversions()
  {
    return $this->allConversions;
  }
  public function setAllConversionsByConversionDate($allConversionsByConversionDate)
  {
    $this->allConversionsByConversionDate = $allConversionsByConversionDate;
  }
  public function getAllConversionsByConversionDate()
  {
    return $this->allConversionsByConversionDate;
  }
  public function setAllConversionsFromClickToCall($allConversionsFromClickToCall)
  {
    $this->allConversionsFromClickToCall = $allConversionsFromClickToCall;
  }
  public function getAllConversionsFromClickToCall()
  {
    return $this->allConversionsFromClickToCall;
  }
  public function setAllConversionsFromDirections($allConversionsFromDirections)
  {
    $this->allConversionsFromDirections = $allConversionsFromDirections;
  }
  public function getAllConversionsFromDirections()
  {
    return $this->allConversionsFromDirections;
  }
  public function setAllConversionsFromInteractionsRate($allConversionsFromInteractionsRate)
  {
    $this->allConversionsFromInteractionsRate = $allConversionsFromInteractionsRate;
  }
  public function getAllConversionsFromInteractionsRate()
  {
    return $this->allConversionsFromInteractionsRate;
  }
  public function setAllConversionsFromInteractionsValuePerInteraction($allConversionsFromInteractionsValuePerInteraction)
  {
    $this->allConversionsFromInteractionsValuePerInteraction = $allConversionsFromInteractionsValuePerInteraction;
  }
  public function getAllConversionsFromInteractionsValuePerInteraction()
  {
    return $this->allConversionsFromInteractionsValuePerInteraction;
  }
  public function setAllConversionsFromMenu($allConversionsFromMenu)
  {
    $this->allConversionsFromMenu = $allConversionsFromMenu;
  }
  public function getAllConversionsFromMenu()
  {
    return $this->allConversionsFromMenu;
  }
  public function setAllConversionsFromOrder($allConversionsFromOrder)
  {
    $this->allConversionsFromOrder = $allConversionsFromOrder;
  }
  public function getAllConversionsFromOrder()
  {
    return $this->allConversionsFromOrder;
  }
  public function setAllConversionsFromOtherEngagement($allConversionsFromOtherEngagement)
  {
    $this->allConversionsFromOtherEngagement = $allConversionsFromOtherEngagement;
  }
  public function getAllConversionsFromOtherEngagement()
  {
    return $this->allConversionsFromOtherEngagement;
  }
  public function setAllConversionsFromStoreVisit($allConversionsFromStoreVisit)
  {
    $this->allConversionsFromStoreVisit = $allConversionsFromStoreVisit;
  }
  public function getAllConversionsFromStoreVisit()
  {
    return $this->allConversionsFromStoreVisit;
  }
  public function setAllConversionsFromStoreWebsite($allConversionsFromStoreWebsite)
  {
    $this->allConversionsFromStoreWebsite = $allConversionsFromStoreWebsite;
  }
  public function getAllConversionsFromStoreWebsite()
  {
    return $this->allConversionsFromStoreWebsite;
  }
  public function setAllConversionsValue($allConversionsValue)
  {
    $this->allConversionsValue = $allConversionsValue;
  }
  public function getAllConversionsValue()
  {
    return $this->allConversionsValue;
  }
  public function setAllConversionsValueByConversionDate($allConversionsValueByConversionDate)
  {
    $this->allConversionsValueByConversionDate = $allConversionsValueByConversionDate;
  }
  public function getAllConversionsValueByConversionDate()
  {
    return $this->allConversionsValueByConversionDate;
  }
  public function setAllConversionsValuePerCost($allConversionsValuePerCost)
  {
    $this->allConversionsValuePerCost = $allConversionsValuePerCost;
  }
  public function getAllConversionsValuePerCost()
  {
    return $this->allConversionsValuePerCost;
  }
  public function setAverageCartSize($averageCartSize)
  {
    $this->averageCartSize = $averageCartSize;
  }
  public function getAverageCartSize()
  {
    return $this->averageCartSize;
  }
  public function setAverageCost($averageCost)
  {
    $this->averageCost = $averageCost;
  }
  public function getAverageCost()
  {
    return $this->averageCost;
  }
  public function setAverageCpc($averageCpc)
  {
    $this->averageCpc = $averageCpc;
  }
  public function getAverageCpc()
  {
    return $this->averageCpc;
  }
  public function setAverageCpm($averageCpm)
  {
    $this->averageCpm = $averageCpm;
  }
  public function getAverageCpm()
  {
    return $this->averageCpm;
  }
  public function setAverageImpressionFrequencyPerUser($averageImpressionFrequencyPerUser)
  {
    $this->averageImpressionFrequencyPerUser = $averageImpressionFrequencyPerUser;
  }
  public function getAverageImpressionFrequencyPerUser()
  {
    return $this->averageImpressionFrequencyPerUser;
  }
  
  public function setAverageOrderValueMicros($averageOrderValueMicros)
  {
    $this->averageOrderValueMicros = $averageOrderValueMicros;
  }
  
  public function getAverageOrderValueMicros()
  {
    return $this->averageOrderValueMicros;
  }
  public function setAverageQualityScore($averageQualityScore)
  {
    $this->averageQualityScore = $averageQualityScore;
  }
  public function getAverageQualityScore()
  {
    return $this->averageQualityScore;
  }
  
  public function setClicks($clicks)
  {
    $this->clicks = $clicks;
  }
  
  public function getClicks()
  {
    return $this->clicks;
  }
  public function setClientAccountConversions($clientAccountConversions)
  {
    $this->clientAccountConversions = $clientAccountConversions;
  }
  public function getClientAccountConversions()
  {
    return $this->clientAccountConversions;
  }
  public function setClientAccountConversionsValue($clientAccountConversionsValue)
  {
    $this->clientAccountConversionsValue = $clientAccountConversionsValue;
  }
  public function getClientAccountConversionsValue()
  {
    return $this->clientAccountConversionsValue;
  }
  
  public function setClientAccountCrossSellCostOfGoodsSoldMicros($clientAccountCrossSellCostOfGoodsSoldMicros)
  {
    $this->clientAccountCrossSellCostOfGoodsSoldMicros = $clientAccountCrossSellCostOfGoodsSoldMicros;
  }
  
  public function getClientAccountCrossSellCostOfGoodsSoldMicros()
  {
    return $this->clientAccountCrossSellCostOfGoodsSoldMicros;
  }
  
  public function setClientAccountCrossSellGrossProfitMicros($clientAccountCrossSellGrossProfitMicros)
  {
    $this->clientAccountCrossSellGrossProfitMicros = $clientAccountCrossSellGrossProfitMicros;
  }
  
  public function getClientAccountCrossSellGrossProfitMicros()
  {
    return $this->clientAccountCrossSellGrossProfitMicros;
  }
  
  public function setClientAccountCrossSellRevenueMicros($clientAccountCrossSellRevenueMicros)
  {
    $this->clientAccountCrossSellRevenueMicros = $clientAccountCrossSellRevenueMicros;
  }
  
  public function getClientAccountCrossSellRevenueMicros()
  {
    return $this->clientAccountCrossSellRevenueMicros;
  }
  public function setClientAccountCrossSellUnitsSold($clientAccountCrossSellUnitsSold)
  {
    $this->clientAccountCrossSellUnitsSold = $clientAccountCrossSellUnitsSold;
  }
  public function getClientAccountCrossSellUnitsSold()
  {
    return $this->clientAccountCrossSellUnitsSold;
  }
  
  public function setClientAccountLeadCostOfGoodsSoldMicros($clientAccountLeadCostOfGoodsSoldMicros)
  {
    $this->clientAccountLeadCostOfGoodsSoldMicros = $clientAccountLeadCostOfGoodsSoldMicros;
  }
  
  public function getClientAccountLeadCostOfGoodsSoldMicros()
  {
    return $this->clientAccountLeadCostOfGoodsSoldMicros;
  }
  
  public function setClientAccountLeadGrossProfitMicros($clientAccountLeadGrossProfitMicros)
  {
    $this->clientAccountLeadGrossProfitMicros = $clientAccountLeadGrossProfitMicros;
  }
  
  public function getClientAccountLeadGrossProfitMicros()
  {
    return $this->clientAccountLeadGrossProfitMicros;
  }
  
  public function setClientAccountLeadRevenueMicros($clientAccountLeadRevenueMicros)
  {
    $this->clientAccountLeadRevenueMicros = $clientAccountLeadRevenueMicros;
  }
  
  public function getClientAccountLeadRevenueMicros()
  {
    return $this->clientAccountLeadRevenueMicros;
  }
  public function setClientAccountLeadUnitsSold($clientAccountLeadUnitsSold)
  {
    $this->clientAccountLeadUnitsSold = $clientAccountLeadUnitsSold;
  }
  public function getClientAccountLeadUnitsSold()
  {
    return $this->clientAccountLeadUnitsSold;
  }
  
  public function setClientAccountViewThroughConversions($clientAccountViewThroughConversions)
  {
    $this->clientAccountViewThroughConversions = $clientAccountViewThroughConversions;
  }
  
  public function getClientAccountViewThroughConversions()
  {
    return $this->clientAccountViewThroughConversions;
  }
  public function setContentBudgetLostImpressionShare($contentBudgetLostImpressionShare)
  {
    $this->contentBudgetLostImpressionShare = $contentBudgetLostImpressionShare;
  }
  public function getContentBudgetLostImpressionShare()
  {
    return $this->contentBudgetLostImpressionShare;
  }
  public function setContentImpressionShare($contentImpressionShare)
  {
    $this->contentImpressionShare = $contentImpressionShare;
  }
  public function getContentImpressionShare()
  {
    return $this->contentImpressionShare;
  }
  public function setContentRankLostImpressionShare($contentRankLostImpressionShare)
  {
    $this->contentRankLostImpressionShare = $contentRankLostImpressionShare;
  }
  public function getContentRankLostImpressionShare()
  {
    return $this->contentRankLostImpressionShare;
  }
  
  public function setConversionCustomMetrics($conversionCustomMetrics)
  {
    $this->conversionCustomMetrics = $conversionCustomMetrics;
  }
  
  public function getConversionCustomMetrics()
  {
    return $this->conversionCustomMetrics;
  }
  public function setConversions($conversions)
  {
    $this->conversions = $conversions;
  }
  public function getConversions()
  {
    return $this->conversions;
  }
  public function setConversionsByConversionDate($conversionsByConversionDate)
  {
    $this->conversionsByConversionDate = $conversionsByConversionDate;
  }
  public function getConversionsByConversionDate()
  {
    return $this->conversionsByConversionDate;
  }
  public function setConversionsFromInteractionsRate($conversionsFromInteractionsRate)
  {
    $this->conversionsFromInteractionsRate = $conversionsFromInteractionsRate;
  }
  public function getConversionsFromInteractionsRate()
  {
    return $this->conversionsFromInteractionsRate;
  }
  public function setConversionsFromInteractionsValuePerInteraction($conversionsFromInteractionsValuePerInteraction)
  {
    $this->conversionsFromInteractionsValuePerInteraction = $conversionsFromInteractionsValuePerInteraction;
  }
  public function getConversionsFromInteractionsValuePerInteraction()
  {
    return $this->conversionsFromInteractionsValuePerInteraction;
  }
  public function setConversionsValue($conversionsValue)
  {
    $this->conversionsValue = $conversionsValue;
  }
  public function getConversionsValue()
  {
    return $this->conversionsValue;
  }
  public function setConversionsValueByConversionDate($conversionsValueByConversionDate)
  {
    $this->conversionsValueByConversionDate = $conversionsValueByConversionDate;
  }
  public function getConversionsValueByConversionDate()
  {
    return $this->conversionsValueByConversionDate;
  }
  public function setConversionsValuePerCost($conversionsValuePerCost)
  {
    $this->conversionsValuePerCost = $conversionsValuePerCost;
  }
  public function getConversionsValuePerCost()
  {
    return $this->conversionsValuePerCost;
  }
  
  public function setCostMicros($costMicros)
  {
    $this->costMicros = $costMicros;
  }
  
  public function getCostMicros()
  {
    return $this->costMicros;
  }
  
  public function setCostOfGoodsSoldMicros($costOfGoodsSoldMicros)
  {
    $this->costOfGoodsSoldMicros = $costOfGoodsSoldMicros;
  }
  
  public function getCostOfGoodsSoldMicros()
  {
    return $this->costOfGoodsSoldMicros;
  }
  public function setCostPerAllConversions($costPerAllConversions)
  {
    $this->costPerAllConversions = $costPerAllConversions;
  }
  public function getCostPerAllConversions()
  {
    return $this->costPerAllConversions;
  }
  public function setCostPerConversion($costPerConversion)
  {
    $this->costPerConversion = $costPerConversion;
  }
  public function getCostPerConversion()
  {
    return $this->costPerConversion;
  }
  public function setCostPerCurrentModelAttributedConversion($costPerCurrentModelAttributedConversion)
  {
    $this->costPerCurrentModelAttributedConversion = $costPerCurrentModelAttributedConversion;
  }
  public function getCostPerCurrentModelAttributedConversion()
  {
    return $this->costPerCurrentModelAttributedConversion;
  }
  public function setCrossDeviceConversions($crossDeviceConversions)
  {
    $this->crossDeviceConversions = $crossDeviceConversions;
  }
  public function getCrossDeviceConversions()
  {
    return $this->crossDeviceConversions;
  }
  public function setCrossDeviceConversionsByConversionDate($crossDeviceConversionsByConversionDate)
  {
    $this->crossDeviceConversionsByConversionDate = $crossDeviceConversionsByConversionDate;
  }
  public function getCrossDeviceConversionsByConversionDate()
  {
    return $this->crossDeviceConversionsByConversionDate;
  }
  public function setCrossDeviceConversionsValue($crossDeviceConversionsValue)
  {
    $this->crossDeviceConversionsValue = $crossDeviceConversionsValue;
  }
  public function getCrossDeviceConversionsValue()
  {
    return $this->crossDeviceConversionsValue;
  }
  public function setCrossDeviceConversionsValueByConversionDate($crossDeviceConversionsValueByConversionDate)
  {
    $this->crossDeviceConversionsValueByConversionDate = $crossDeviceConversionsValueByConversionDate;
  }
  public function getCrossDeviceConversionsValueByConversionDate()
  {
    return $this->crossDeviceConversionsValueByConversionDate;
  }
  
  public function setCrossSellCostOfGoodsSoldMicros($crossSellCostOfGoodsSoldMicros)
  {
    $this->crossSellCostOfGoodsSoldMicros = $crossSellCostOfGoodsSoldMicros;
  }
  
  public function getCrossSellCostOfGoodsSoldMicros()
  {
    return $this->crossSellCostOfGoodsSoldMicros;
  }
  
  public function setCrossSellGrossProfitMicros($crossSellGrossProfitMicros)
  {
    $this->crossSellGrossProfitMicros = $crossSellGrossProfitMicros;
  }
  
  public function getCrossSellGrossProfitMicros()
  {
    return $this->crossSellGrossProfitMicros;
  }
  
  public function setCrossSellRevenueMicros($crossSellRevenueMicros)
  {
    $this->crossSellRevenueMicros = $crossSellRevenueMicros;
  }
  
  public function getCrossSellRevenueMicros()
  {
    return $this->crossSellRevenueMicros;
  }
  public function setCrossSellUnitsSold($crossSellUnitsSold)
  {
    $this->crossSellUnitsSold = $crossSellUnitsSold;
  }
  public function getCrossSellUnitsSold()
  {
    return $this->crossSellUnitsSold;
  }
  public function setCtr($ctr)
  {
    $this->ctr = $ctr;
  }
  public function getCtr()
  {
    return $this->ctr;
  }
  public function setGeneralInvalidClickRate($generalInvalidClickRate)
  {
    $this->generalInvalidClickRate = $generalInvalidClickRate;
  }
  public function getGeneralInvalidClickRate()
  {
    return $this->generalInvalidClickRate;
  }
  
  public function setGeneralInvalidClicks($generalInvalidClicks)
  {
    $this->generalInvalidClicks = $generalInvalidClicks;
  }
  
  public function getGeneralInvalidClicks()
  {
    return $this->generalInvalidClicks;
  }
  public function setGrossProfitMargin($grossProfitMargin)
  {
    $this->grossProfitMargin = $grossProfitMargin;
  }
  public function getGrossProfitMargin()
  {
    return $this->grossProfitMargin;
  }
  
  public function setGrossProfitMicros($grossProfitMicros)
  {
    $this->grossProfitMicros = $grossProfitMicros;
  }
  
  public function getGrossProfitMicros()
  {
    return $this->grossProfitMicros;
  }
  
  public function setHistoricalCreativeQualityScore($historicalCreativeQualityScore)
  {
    $this->historicalCreativeQualityScore = $historicalCreativeQualityScore;
  }
  
  public function getHistoricalCreativeQualityScore()
  {
    return $this->historicalCreativeQualityScore;
  }
  
  public function setHistoricalLandingPageQualityScore($historicalLandingPageQualityScore)
  {
    $this->historicalLandingPageQualityScore = $historicalLandingPageQualityScore;
  }
  
  public function getHistoricalLandingPageQualityScore()
  {
    return $this->historicalLandingPageQualityScore;
  }
  
  public function setHistoricalQualityScore($historicalQualityScore)
  {
    $this->historicalQualityScore = $historicalQualityScore;
  }
  
  public function getHistoricalQualityScore()
  {
    return $this->historicalQualityScore;
  }
  
  public function setHistoricalSearchPredictedCtr($historicalSearchPredictedCtr)
  {
    $this->historicalSearchPredictedCtr = $historicalSearchPredictedCtr;
  }
  
  public function getHistoricalSearchPredictedCtr()
  {
    return $this->historicalSearchPredictedCtr;
  }
  
  public function setImpressions($impressions)
  {
    $this->impressions = $impressions;
  }
  
  public function getImpressions()
  {
    return $this->impressions;
  }
  
  public function setInteractionEventTypes($interactionEventTypes)
  {
    $this->interactionEventTypes = $interactionEventTypes;
  }
  
  public function getInteractionEventTypes()
  {
    return $this->interactionEventTypes;
  }
  public function setInteractionRate($interactionRate)
  {
    $this->interactionRate = $interactionRate;
  }
  public function getInteractionRate()
  {
    return $this->interactionRate;
  }
  
  public function setInteractions($interactions)
  {
    $this->interactions = $interactions;
  }
  
  public function getInteractions()
  {
    return $this->interactions;
  }
  public function setInvalidClickRate($invalidClickRate)
  {
    $this->invalidClickRate = $invalidClickRate;
  }
  public function getInvalidClickRate()
  {
    return $this->invalidClickRate;
  }
  
  public function setInvalidClicks($invalidClicks)
  {
    $this->invalidClicks = $invalidClicks;
  }
  
  public function getInvalidClicks()
  {
    return $this->invalidClicks;
  }
  
  public function setLeadCostOfGoodsSoldMicros($leadCostOfGoodsSoldMicros)
  {
    $this->leadCostOfGoodsSoldMicros = $leadCostOfGoodsSoldMicros;
  }
  
  public function getLeadCostOfGoodsSoldMicros()
  {
    return $this->leadCostOfGoodsSoldMicros;
  }
  
  public function setLeadGrossProfitMicros($leadGrossProfitMicros)
  {
    $this->leadGrossProfitMicros = $leadGrossProfitMicros;
  }
  
  public function getLeadGrossProfitMicros()
  {
    return $this->leadGrossProfitMicros;
  }
  
  public function setLeadRevenueMicros($leadRevenueMicros)
  {
    $this->leadRevenueMicros = $leadRevenueMicros;
  }
  
  public function getLeadRevenueMicros()
  {
    return $this->leadRevenueMicros;
  }
  public function setLeadUnitsSold($leadUnitsSold)
  {
    $this->leadUnitsSold = $leadUnitsSold;
  }
  public function getLeadUnitsSold()
  {
    return $this->leadUnitsSold;
  }
  public function setMobileFriendlyClicksPercentage($mobileFriendlyClicksPercentage)
  {
    $this->mobileFriendlyClicksPercentage = $mobileFriendlyClicksPercentage;
  }
  public function getMobileFriendlyClicksPercentage()
  {
    return $this->mobileFriendlyClicksPercentage;
  }
  public function setOrders($orders)
  {
    $this->orders = $orders;
  }
  public function getOrders()
  {
    return $this->orders;
  }
  
  public function setRawEventConversionMetrics($rawEventConversionMetrics)
  {
    $this->rawEventConversionMetrics = $rawEventConversionMetrics;
  }
  
  public function getRawEventConversionMetrics()
  {
    return $this->rawEventConversionMetrics;
  }
  
  public function setRevenueMicros($revenueMicros)
  {
    $this->revenueMicros = $revenueMicros;
  }
  
  public function getRevenueMicros()
  {
    return $this->revenueMicros;
  }
  public function setSearchAbsoluteTopImpressionShare($searchAbsoluteTopImpressionShare)
  {
    $this->searchAbsoluteTopImpressionShare = $searchAbsoluteTopImpressionShare;
  }
  public function getSearchAbsoluteTopImpressionShare()
  {
    return $this->searchAbsoluteTopImpressionShare;
  }
  public function setSearchBudgetLostAbsoluteTopImpressionShare($searchBudgetLostAbsoluteTopImpressionShare)
  {
    $this->searchBudgetLostAbsoluteTopImpressionShare = $searchBudgetLostAbsoluteTopImpressionShare;
  }
  public function getSearchBudgetLostAbsoluteTopImpressionShare()
  {
    return $this->searchBudgetLostAbsoluteTopImpressionShare;
  }
  public function setSearchBudgetLostImpressionShare($searchBudgetLostImpressionShare)
  {
    $this->searchBudgetLostImpressionShare = $searchBudgetLostImpressionShare;
  }
  public function getSearchBudgetLostImpressionShare()
  {
    return $this->searchBudgetLostImpressionShare;
  }
  public function setSearchBudgetLostTopImpressionShare($searchBudgetLostTopImpressionShare)
  {
    $this->searchBudgetLostTopImpressionShare = $searchBudgetLostTopImpressionShare;
  }
  public function getSearchBudgetLostTopImpressionShare()
  {
    return $this->searchBudgetLostTopImpressionShare;
  }
  public function setSearchClickShare($searchClickShare)
  {
    $this->searchClickShare = $searchClickShare;
  }
  public function getSearchClickShare()
  {
    return $this->searchClickShare;
  }
  public function setSearchExactMatchImpressionShare($searchExactMatchImpressionShare)
  {
    $this->searchExactMatchImpressionShare = $searchExactMatchImpressionShare;
  }
  public function getSearchExactMatchImpressionShare()
  {
    return $this->searchExactMatchImpressionShare;
  }
  public function setSearchImpressionShare($searchImpressionShare)
  {
    $this->searchImpressionShare = $searchImpressionShare;
  }
  public function getSearchImpressionShare()
  {
    return $this->searchImpressionShare;
  }
  public function setSearchRankLostAbsoluteTopImpressionShare($searchRankLostAbsoluteTopImpressionShare)
  {
    $this->searchRankLostAbsoluteTopImpressionShare = $searchRankLostAbsoluteTopImpressionShare;
  }
  public function getSearchRankLostAbsoluteTopImpressionShare()
  {
    return $this->searchRankLostAbsoluteTopImpressionShare;
  }
  public function setSearchRankLostImpressionShare($searchRankLostImpressionShare)
  {
    $this->searchRankLostImpressionShare = $searchRankLostImpressionShare;
  }
  public function getSearchRankLostImpressionShare()
  {
    return $this->searchRankLostImpressionShare;
  }
  public function setSearchRankLostTopImpressionShare($searchRankLostTopImpressionShare)
  {
    $this->searchRankLostTopImpressionShare = $searchRankLostTopImpressionShare;
  }
  public function getSearchRankLostTopImpressionShare()
  {
    return $this->searchRankLostTopImpressionShare;
  }
  public function setSearchTopImpressionShare($searchTopImpressionShare)
  {
    $this->searchTopImpressionShare = $searchTopImpressionShare;
  }
  public function getSearchTopImpressionShare()
  {
    return $this->searchTopImpressionShare;
  }
  public function setTopImpressionPercentage($topImpressionPercentage)
  {
    $this->topImpressionPercentage = $topImpressionPercentage;
  }
  public function getTopImpressionPercentage()
  {
    return $this->topImpressionPercentage;
  }
  
  public function setUniqueUsers($uniqueUsers)
  {
    $this->uniqueUsers = $uniqueUsers;
  }
  
  public function getUniqueUsers()
  {
    return $this->uniqueUsers;
  }
  public function setUnitsSold($unitsSold)
  {
    $this->unitsSold = $unitsSold;
  }
  public function getUnitsSold()
  {
    return $this->unitsSold;
  }
  public function setValuePerAllConversions($valuePerAllConversions)
  {
    $this->valuePerAllConversions = $valuePerAllConversions;
  }
  public function getValuePerAllConversions()
  {
    return $this->valuePerAllConversions;
  }
  public function setValuePerAllConversionsByConversionDate($valuePerAllConversionsByConversionDate)
  {
    $this->valuePerAllConversionsByConversionDate = $valuePerAllConversionsByConversionDate;
  }
  public function getValuePerAllConversionsByConversionDate()
  {
    return $this->valuePerAllConversionsByConversionDate;
  }
  public function setValuePerConversion($valuePerConversion)
  {
    $this->valuePerConversion = $valuePerConversion;
  }
  public function getValuePerConversion()
  {
    return $this->valuePerConversion;
  }
  public function setValuePerConversionsByConversionDate($valuePerConversionsByConversionDate)
  {
    $this->valuePerConversionsByConversionDate = $valuePerConversionsByConversionDate;
  }
  public function getValuePerConversionsByConversionDate()
  {
    return $this->valuePerConversionsByConversionDate;
  }
  public function setVisits($visits)
  {
    $this->visits = $visits;
  }
  public function getVisits()
  {
    return $this->visits;
  }
}


class_alias(GoogleAdsSearchads360V0CommonMetrics::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonMetrics');
