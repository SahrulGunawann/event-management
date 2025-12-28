<?php


namespace Google\Service\Vault;

class CountArtifactsMetadata extends \Google\Model
{
  
  public $endTime;
  
  public $matterId;
  protected $queryType = Query::class;
  protected $queryDataType = '';
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMatterId($matterId)
  {
    $this->matterId = $matterId;
  }
  
  public function getMatterId()
  {
    return $this->matterId;
  }
  
  public function setQuery(Query $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(CountArtifactsMetadata::class, 'Google_Service_Vault_CountArtifactsMetadata');
