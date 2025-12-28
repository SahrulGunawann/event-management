<?php


namespace Google\Service\Bigquery;

class CloneDefinition extends \Google\Model
{
  protected $baseTableReferenceType = TableReference::class;
  protected $baseTableReferenceDataType = '';
  
  public $cloneTime;

  
  public function setBaseTableReference(TableReference $baseTableReference)
  {
    $this->baseTableReference = $baseTableReference;
  }
  
  public function getBaseTableReference()
  {
    return $this->baseTableReference;
  }
  
  public function setCloneTime($cloneTime)
  {
    $this->cloneTime = $cloneTime;
  }
  
  public function getCloneTime()
  {
    return $this->cloneTime;
  }
}


class_alias(CloneDefinition::class, 'Google_Service_Bigquery_CloneDefinition');
