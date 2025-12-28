<?php


namespace Google\Service\Spanner;

class IndexAdvice extends \Google\Collection
{
  protected $collection_key = 'ddl';
  
  public $ddl;
  
  public $improvementFactor;

  
  public function setDdl($ddl)
  {
    $this->ddl = $ddl;
  }
  
  public function getDdl()
  {
    return $this->ddl;
  }
  public function setImprovementFactor($improvementFactor)
  {
    $this->improvementFactor = $improvementFactor;
  }
  public function getImprovementFactor()
  {
    return $this->improvementFactor;
  }
}


class_alias(IndexAdvice::class, 'Google_Service_Spanner_IndexAdvice');
