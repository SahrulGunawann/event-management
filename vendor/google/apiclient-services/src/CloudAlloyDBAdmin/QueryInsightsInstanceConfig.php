<?php


namespace Google\Service\CloudAlloyDBAdmin;

class QueryInsightsInstanceConfig extends \Google\Model
{
  
  public $queryPlansPerMinute;
  
  public $queryStringLength;
  
  public $recordApplicationTags;
  
  public $recordClientAddress;

  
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


class_alias(QueryInsightsInstanceConfig::class, 'Google_Service_CloudAlloyDBAdmin_QueryInsightsInstanceConfig');
