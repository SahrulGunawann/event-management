<?php


namespace Google\Service\Dataproc;

class PoolData extends \Google\Collection
{
  protected $collection_key = 'stageIds';
  
  public $name;
  
  public $stageIds;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStageIds($stageIds)
  {
    $this->stageIds = $stageIds;
  }
  
  public function getStageIds()
  {
    return $this->stageIds;
  }
}


class_alias(PoolData::class, 'Google_Service_Dataproc_PoolData');
