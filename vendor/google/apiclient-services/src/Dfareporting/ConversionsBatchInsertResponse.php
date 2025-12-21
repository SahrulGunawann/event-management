<?php


namespace Google\Service\Dfareporting;

class ConversionsBatchInsertResponse extends \Google\Collection
{
  protected $collection_key = 'status';
  
  public $hasFailures;
  
  public $kind;
  protected $statusType = ConversionStatus::class;
  protected $statusDataType = 'array';

  
  public function setHasFailures($hasFailures)
  {
    $this->hasFailures = $hasFailures;
  }
  
  public function getHasFailures()
  {
    return $this->hasFailures;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ConversionsBatchInsertResponse::class, 'Google_Service_Dfareporting_ConversionsBatchInsertResponse');
