<?php


namespace Google\Service\Bigquery;

class SparkStatistics extends \Google\Model
{
  
  public $endpoints;
  
  public $gcsStagingBucket;
  
  public $kmsKeyName;
  protected $loggingInfoType = SparkLoggingInfo::class;
  protected $loggingInfoDataType = '';
  
  public $sparkJobId;
  
  public $sparkJobLocation;

  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setGcsStagingBucket($gcsStagingBucket)
  {
    $this->gcsStagingBucket = $gcsStagingBucket;
  }
  
  public function getGcsStagingBucket()
  {
    return $this->gcsStagingBucket;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLoggingInfo(SparkLoggingInfo $loggingInfo)
  {
    $this->loggingInfo = $loggingInfo;
  }
  
  public function getLoggingInfo()
  {
    return $this->loggingInfo;
  }
  
  public function setSparkJobId($sparkJobId)
  {
    $this->sparkJobId = $sparkJobId;
  }
  
  public function getSparkJobId()
  {
    return $this->sparkJobId;
  }
  
  public function setSparkJobLocation($sparkJobLocation)
  {
    $this->sparkJobLocation = $sparkJobLocation;
  }
  
  public function getSparkJobLocation()
  {
    return $this->sparkJobLocation;
  }
}


class_alias(SparkStatistics::class, 'Google_Service_Bigquery_SparkStatistics');
