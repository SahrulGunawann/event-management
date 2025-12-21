<?php


namespace Google\Service\ShoppingContent;

class TopicTrends extends \Google\Model
{
  
  public $customerCountryCode;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $last120DaysSearchInterest;
  
  public $last30DaysSearchInterest;
  
  public $last7DaysSearchInterest;
  
  public $last90DaysSearchInterest;
  
  public $next7DaysSearchInterest;
  
  public $searchInterest;
  
  public $topic;

  
  public function setCustomerCountryCode($customerCountryCode)
  {
    $this->customerCountryCode = $customerCountryCode;
  }
  
  public function getCustomerCountryCode()
  {
    return $this->customerCountryCode;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  public function setLast120DaysSearchInterest($last120DaysSearchInterest)
  {
    $this->last120DaysSearchInterest = $last120DaysSearchInterest;
  }
  public function getLast120DaysSearchInterest()
  {
    return $this->last120DaysSearchInterest;
  }
  public function setLast30DaysSearchInterest($last30DaysSearchInterest)
  {
    $this->last30DaysSearchInterest = $last30DaysSearchInterest;
  }
  public function getLast30DaysSearchInterest()
  {
    return $this->last30DaysSearchInterest;
  }
  public function setLast7DaysSearchInterest($last7DaysSearchInterest)
  {
    $this->last7DaysSearchInterest = $last7DaysSearchInterest;
  }
  public function getLast7DaysSearchInterest()
  {
    return $this->last7DaysSearchInterest;
  }
  public function setLast90DaysSearchInterest($last90DaysSearchInterest)
  {
    $this->last90DaysSearchInterest = $last90DaysSearchInterest;
  }
  public function getLast90DaysSearchInterest()
  {
    return $this->last90DaysSearchInterest;
  }
  public function setNext7DaysSearchInterest($next7DaysSearchInterest)
  {
    $this->next7DaysSearchInterest = $next7DaysSearchInterest;
  }
  public function getNext7DaysSearchInterest()
  {
    return $this->next7DaysSearchInterest;
  }
  public function setSearchInterest($searchInterest)
  {
    $this->searchInterest = $searchInterest;
  }
  public function getSearchInterest()
  {
    return $this->searchInterest;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(TopicTrends::class, 'Google_Service_ShoppingContent_TopicTrends');
