<?php


namespace Google\Service\AdMob;

class MediationReportSpecSortCondition extends \Google\Model
{
  
  public const DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const DIMENSION_DATE = 'DATE';
  
  public const DIMENSION_MONTH = 'MONTH';
  
  public const DIMENSION_WEEK = 'WEEK';
  
  public const DIMENSION_AD_SOURCE = 'AD_SOURCE';
  
  public const DIMENSION_AD_SOURCE_INSTANCE = 'AD_SOURCE_INSTANCE';
  
  public const DIMENSION_AD_UNIT = 'AD_UNIT';
  
  public const DIMENSION_APP = 'APP';
  
  public const DIMENSION_MEDIATION_GROUP = 'MEDIATION_GROUP';
  
  public const DIMENSION_COUNTRY = 'COUNTRY';
  
  public const DIMENSION_FORMAT = 'FORMAT';
  
  public const DIMENSION_PLATFORM = 'PLATFORM';
  
  public const DIMENSION_MOBILE_OS_VERSION = 'MOBILE_OS_VERSION';
  
  public const DIMENSION_GMA_SDK_VERSION = 'GMA_SDK_VERSION';
  
  public const DIMENSION_APP_VERSION_NAME = 'APP_VERSION_NAME';
  
  public const DIMENSION_SERVING_RESTRICTION = 'SERVING_RESTRICTION';
  
  public const METRIC_METRIC_UNSPECIFIED = 'METRIC_UNSPECIFIED';
  
  public const METRIC_AD_REQUESTS = 'AD_REQUESTS';
  
  public const METRIC_CLICKS = 'CLICKS';
  
  public const METRIC_ESTIMATED_EARNINGS = 'ESTIMATED_EARNINGS';
  
  public const METRIC_IMPRESSIONS = 'IMPRESSIONS';
  
  public const METRIC_IMPRESSION_CTR = 'IMPRESSION_CTR';
  
  public const METRIC_MATCHED_REQUESTS = 'MATCHED_REQUESTS';
  
  public const METRIC_MATCH_RATE = 'MATCH_RATE';
  
  public const METRIC_OBSERVED_ECPM = 'OBSERVED_ECPM';
  
  public const ORDER_SORT_ORDER_UNSPECIFIED = 'SORT_ORDER_UNSPECIFIED';
  
  public const ORDER_ASCENDING = 'ASCENDING';
  
  public const ORDER_DESCENDING = 'DESCENDING';
  
  public $dimension;
  
  public $metric;
  
  public $order;

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setOrder($order)
  {
    $this->order = $order;
  }
  
  public function getOrder()
  {
    return $this->order;
  }
}


class_alias(MediationReportSpecSortCondition::class, 'Google_Service_AdMob_MediationReportSpecSortCondition');
