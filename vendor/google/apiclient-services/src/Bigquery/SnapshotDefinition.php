<?php


namespace Google\Service\Bigquery;

class SnapshotDefinition extends \Google\Model
{
  protected $baseTableReferenceType = TableReference::class;
  protected $baseTableReferenceDataType = '';
  
  public $snapshotTime;

  
  public function setBaseTableReference(TableReference $baseTableReference)
  {
    $this->baseTableReference = $baseTableReference;
  }
  
  public function getBaseTableReference()
  {
    return $this->baseTableReference;
  }
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
}


class_alias(SnapshotDefinition::class, 'Google_Service_Bigquery_SnapshotDefinition');
