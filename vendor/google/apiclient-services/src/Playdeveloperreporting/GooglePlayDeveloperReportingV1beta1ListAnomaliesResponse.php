<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1ListAnomaliesResponse extends \Google\Collection
{
  protected $collection_key = 'anomalies';
  protected $anomaliesType = GooglePlayDeveloperReportingV1beta1Anomaly::class;
  protected $anomaliesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAnomalies($anomalies)
  {
    $this->anomalies = $anomalies;
  }
  
  public function getAnomalies()
  {
    return $this->anomalies;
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


class_alias(GooglePlayDeveloperReportingV1beta1ListAnomaliesResponse::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1ListAnomaliesResponse');
