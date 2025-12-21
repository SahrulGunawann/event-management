<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueSecurityContextAggregatedCount extends \Google\Model
{
  
  public $key;
  
  public $value;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudSecuritycenterV2IssueSecurityContextAggregatedCount::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueSecurityContextAggregatedCount');
