<?php


namespace Google\Service\Bigquery;

class StagePerformanceStandaloneInsight extends \Google\Collection
{
  protected $collection_key = 'highCardinalityJoins';
  protected $biEngineReasonsType = BiEngineReason::class;
  protected $biEngineReasonsDataType = 'array';
  protected $highCardinalityJoinsType = HighCardinalityJoin::class;
  protected $highCardinalityJoinsDataType = 'array';
  
  public $insufficientShuffleQuota;
  protected $partitionSkewType = PartitionSkew::class;
  protected $partitionSkewDataType = '';
  
  public $slotContention;
  
  public $stageId;

  
  public function setBiEngineReasons($biEngineReasons)
  {
    $this->biEngineReasons = $biEngineReasons;
  }
  
  public function getBiEngineReasons()
  {
    return $this->biEngineReasons;
  }
  
  public function setHighCardinalityJoins($highCardinalityJoins)
  {
    $this->highCardinalityJoins = $highCardinalityJoins;
  }
  
  public function getHighCardinalityJoins()
  {
    return $this->highCardinalityJoins;
  }
  
  public function setInsufficientShuffleQuota($insufficientShuffleQuota)
  {
    $this->insufficientShuffleQuota = $insufficientShuffleQuota;
  }
  
  public function getInsufficientShuffleQuota()
  {
    return $this->insufficientShuffleQuota;
  }
  
  public function setPartitionSkew(PartitionSkew $partitionSkew)
  {
    $this->partitionSkew = $partitionSkew;
  }
  
  public function getPartitionSkew()
  {
    return $this->partitionSkew;
  }
  
  public function setSlotContention($slotContention)
  {
    $this->slotContention = $slotContention;
  }
  
  public function getSlotContention()
  {
    return $this->slotContention;
  }
  
  public function setStageId($stageId)
  {
    $this->stageId = $stageId;
  }
  
  public function getStageId()
  {
    return $this->stageId;
  }
}


class_alias(StagePerformanceStandaloneInsight::class, 'Google_Service_Bigquery_StagePerformanceStandaloneInsight');
