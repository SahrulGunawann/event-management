<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1RequestLoggingConfig extends \Google\Model
{
  
  public $bigqueryTableName;
  
  public $samplingPercentage;

  
  public function setBigqueryTableName($bigqueryTableName)
  {
    $this->bigqueryTableName = $bigqueryTableName;
  }
  
  public function getBigqueryTableName()
  {
    return $this->bigqueryTableName;
  }
  public function setSamplingPercentage($samplingPercentage)
  {
    $this->samplingPercentage = $samplingPercentage;
  }
  public function getSamplingPercentage()
  {
    return $this->samplingPercentage;
  }
}


class_alias(GoogleCloudMlV1RequestLoggingConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1RequestLoggingConfig');
