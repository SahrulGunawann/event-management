<?php


namespace Google\Service\AdExchangeBuyer;

class CreativeDealIds extends \Google\Collection
{
  protected $collection_key = 'dealStatuses';
  protected $dealStatusesType = CreativeDealIdsDealStatuses::class;
  protected $dealStatusesDataType = 'array';
  public $kind;

  
  public function setDealStatuses($dealStatuses)
  {
    $this->dealStatuses = $dealStatuses;
  }
  
  public function getDealStatuses()
  {
    return $this->dealStatuses;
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


class_alias(CreativeDealIds::class, 'Google_Service_AdExchangeBuyer_CreativeDealIds');
