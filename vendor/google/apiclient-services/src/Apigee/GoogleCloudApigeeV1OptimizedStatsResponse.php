<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1OptimizedStatsResponse extends \Google\Collection
{
  protected $collection_key = 'TimeUnit';
  protected $internal_gapi_mappings = [
        "timeUnit" => "TimeUnit",
  ];
  
  public $timeUnit;
  protected $metaDataType = GoogleCloudApigeeV1Metadata::class;
  protected $metaDataDataType = '';
  
  public $resultTruncated;
  protected $statsType = GoogleCloudApigeeV1OptimizedStatsNode::class;
  protected $statsDataType = '';

  
  public function setTimeUnit($timeUnit)
  {
    $this->timeUnit = $timeUnit;
  }
  
  public function getTimeUnit()
  {
    return $this->timeUnit;
  }
  
  public function setMetaData(GoogleCloudApigeeV1Metadata $metaData)
  {
    $this->metaData = $metaData;
  }
  
  public function getMetaData()
  {
    return $this->metaData;
  }
  
  public function setResultTruncated($resultTruncated)
  {
    $this->resultTruncated = $resultTruncated;
  }
  
  public function getResultTruncated()
  {
    return $this->resultTruncated;
  }
  
  public function setStats(GoogleCloudApigeeV1OptimizedStatsNode $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
}


class_alias(GoogleCloudApigeeV1OptimizedStatsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OptimizedStatsResponse');
