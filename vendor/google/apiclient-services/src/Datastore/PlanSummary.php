<?php


namespace Google\Service\Datastore;

class PlanSummary extends \Google\Collection
{
  protected $collection_key = 'indexesUsed';
  
  public $indexesUsed;

  
  public function setIndexesUsed($indexesUsed)
  {
    $this->indexesUsed = $indexesUsed;
  }
  
  public function getIndexesUsed()
  {
    return $this->indexesUsed;
  }
}


class_alias(PlanSummary::class, 'Google_Service_Datastore_PlanSummary');
