<?php


namespace Google\Service\Analytics;

class AdWordsAccount extends \Google\Model
{
  
  public $autoTaggingEnabled;
  
  public $customerId;
  
  public $kind;

  
  public function setAutoTaggingEnabled($autoTaggingEnabled)
  {
    $this->autoTaggingEnabled = $autoTaggingEnabled;
  }
  
  public function getAutoTaggingEnabled()
  {
    return $this->autoTaggingEnabled;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(AdWordsAccount::class, 'Google_Service_Analytics_AdWordsAccount');
