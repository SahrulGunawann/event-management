<?php


namespace Google\Service\ShoppingContent;

class AccountStatusProducts extends \Google\Collection
{
  protected $collection_key = 'itemLevelIssues';
  
  public $channel;
  
  public $country;
  
  public $destination;
  protected $itemLevelIssuesType = AccountStatusItemLevelIssue::class;
  protected $itemLevelIssuesDataType = 'array';
  protected $statisticsType = AccountStatusStatistics::class;
  protected $statisticsDataType = '';

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setItemLevelIssues($itemLevelIssues)
  {
    $this->itemLevelIssues = $itemLevelIssues;
  }
  
  public function getItemLevelIssues()
  {
    return $this->itemLevelIssues;
  }
  
  public function setStatistics(AccountStatusStatistics $statistics)
  {
    $this->statistics = $statistics;
  }
  
  public function getStatistics()
  {
    return $this->statistics;
  }
}


class_alias(AccountStatusProducts::class, 'Google_Service_ShoppingContent_AccountStatusProducts');
