<?php


namespace Google\Service\DataManager;

class PairData extends \Google\Collection
{
  protected $collection_key = 'pairIds';
  
  public $pairIds;

  
  public function setPairIds($pairIds)
  {
    $this->pairIds = $pairIds;
  }
  
  public function getPairIds()
  {
    return $this->pairIds;
  }
}


class_alias(PairData::class, 'Google_Service_DataManager_PairData');
