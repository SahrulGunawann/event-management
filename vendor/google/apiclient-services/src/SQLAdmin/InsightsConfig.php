<?php


namespace Google\Service\SQLAdmin;

class InsightsConfig extends \Google\Model
{
  
  public $queryInsightsEnabled;
  
  public $queryPlansPerMinute;
  
  public $queryStringLength;
  
  public $recordApplicationTags;
  
  public $recordClientAddress;

  
  public function setQueryInsightsEnabled($queryInsightsEnabled)
  {
    $this->queryInsightsEnabled = $queryInsightsEnabled;
  }
  
  public function getQueryInsightsEnabled()
  {
    return $this->queryInsightsEnabled;
  }
  
  public function setQueryPlansPerMinute($queryPlansPerMinute)
  {
    $this->queryPlansPerMinute = $queryPlansPerMinute;
  }
  
  public function getQueryPlansPerMinute()
  {
    return $this->queryPlansPerMinute;
  }
  
  public function setQueryStringLength($queryStringLength)
  {
    $this->queryStringLength = $queryStringLength;
  }
  
  public function getQueryStringLength()
  {
    return $this->queryStringLength;
  }
  
  public function setRecordApplicationTags($recordApplicationTags)
  {
    $this->recordApplicationTags = $recordApplicationTags;
  }
  
  public function getRecordApplicationTags()
  {
    return $this->recordApplicationTags;
  }
  
  public function setRecordClientAddress($recordClientAddress)
  {
    $this->recordClientAddress = $recordClientAddress;
  }
  
  public function getRecordClientAddress()
  {
    return $this->recordClientAddress;
  }
}


class_alias(InsightsConfig::class, 'Google_Service_SQLAdmin_InsightsConfig');
