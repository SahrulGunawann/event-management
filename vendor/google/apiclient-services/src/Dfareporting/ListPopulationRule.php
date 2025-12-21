<?php


namespace Google\Service\Dfareporting;

class ListPopulationRule extends \Google\Collection
{
  protected $collection_key = 'listPopulationClauses';
  
  public $floodlightActivityId;
  
  public $floodlightActivityName;
  protected $listPopulationClausesType = ListPopulationClause::class;
  protected $listPopulationClausesDataType = 'array';

  
  public function setFloodlightActivityId($floodlightActivityId)
  {
    $this->floodlightActivityId = $floodlightActivityId;
  }
  
  public function getFloodlightActivityId()
  {
    return $this->floodlightActivityId;
  }
  
  public function setFloodlightActivityName($floodlightActivityName)
  {
    $this->floodlightActivityName = $floodlightActivityName;
  }
  
  public function getFloodlightActivityName()
  {
    return $this->floodlightActivityName;
  }
  
  public function setListPopulationClauses($listPopulationClauses)
  {
    $this->listPopulationClauses = $listPopulationClauses;
  }
  
  public function getListPopulationClauses()
  {
    return $this->listPopulationClauses;
  }
}


class_alias(ListPopulationRule::class, 'Google_Service_Dfareporting_ListPopulationRule');
