<?php


namespace Google\Service\Dataproc;

class SparkPlanGraphEdge extends \Google\Model
{
  
  public $fromId;
  
  public $toId;

  
  public function setFromId($fromId)
  {
    $this->fromId = $fromId;
  }
  
  public function getFromId()
  {
    return $this->fromId;
  }
  
  public function setToId($toId)
  {
    $this->toId = $toId;
  }
  
  public function getToId()
  {
    return $this->toId;
  }
}


class_alias(SparkPlanGraphEdge::class, 'Google_Service_Dataproc_SparkPlanGraphEdge');
