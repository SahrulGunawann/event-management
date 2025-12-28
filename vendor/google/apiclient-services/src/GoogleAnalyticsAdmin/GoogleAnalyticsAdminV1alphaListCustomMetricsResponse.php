<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListCustomMetricsResponse extends \Google\Collection
{
  protected $collection_key = 'customMetrics';
  protected $customMetricsType = GoogleAnalyticsAdminV1alphaCustomMetric::class;
  protected $customMetricsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomMetrics($customMetrics)
  {
    $this->customMetrics = $customMetrics;
  }
  
  public function getCustomMetrics()
  {
    return $this->customMetrics;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaListCustomMetricsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListCustomMetricsResponse');
