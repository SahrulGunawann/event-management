<?php


namespace Google\Service\AdExchangeBuyer;

class CreativeFilteringReasons extends \Google\Collection
{
  protected $collection_key = 'reasons';
  public $date;
  protected $reasonsType = CreativeFilteringReasonsReasons::class;
  protected $reasonsDataType = 'array';

  public function setDate($date)
  {
    $this->date = $date;
  }
  public function getDate()
  {
    return $this->date;
  }
  
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  
  public function getReasons()
  {
    return $this->reasons;
  }
}


class_alias(CreativeFilteringReasons::class, 'Google_Service_AdExchangeBuyer_CreativeFilteringReasons');
