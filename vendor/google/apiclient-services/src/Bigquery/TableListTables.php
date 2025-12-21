<?php


namespace Google\Service\Bigquery;

class TableListTables extends \Google\Model
{
  protected $clusteringType = Clustering::class;
  protected $clusteringDataType = '';
  
  public $creationTime;
  
  public $expirationTime;
  
  public $friendlyName;
  
  public $id;
  
  public $kind;
  
  public $labels;
  protected $rangePartitioningType = RangePartitioning::class;
  protected $rangePartitioningDataType = '';
  
  public $requirePartitionFilter;
  protected $tableReferenceType = TableReference::class;
  protected $tableReferenceDataType = '';
  protected $timePartitioningType = TimePartitioning::class;
  protected $timePartitioningDataType = '';
  
  public $type;
  protected $viewType = TableListTablesView::class;
  protected $viewDataType = '';

  
  public function setClustering(Clustering $clustering)
  {
    $this->clustering = $clustering;
  }
  
  public function getClustering()
  {
    return $this->clustering;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setFriendlyName($friendlyName)
  {
    $this->friendlyName = $friendlyName;
  }
  
  public function getFriendlyName()
  {
    return $this->friendlyName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setRangePartitioning(RangePartitioning $rangePartitioning)
  {
    $this->rangePartitioning = $rangePartitioning;
  }
  
  public function getRangePartitioning()
  {
    return $this->rangePartitioning;
  }
  
  public function setRequirePartitionFilter($requirePartitionFilter)
  {
    $this->requirePartitionFilter = $requirePartitionFilter;
  }
  
  public function getRequirePartitionFilter()
  {
    return $this->requirePartitionFilter;
  }
  
  public function setTableReference(TableReference $tableReference)
  {
    $this->tableReference = $tableReference;
  }
  
  public function getTableReference()
  {
    return $this->tableReference;
  }
  
  public function setTimePartitioning(TimePartitioning $timePartitioning)
  {
    $this->timePartitioning = $timePartitioning;
  }
  
  public function getTimePartitioning()
  {
    return $this->timePartitioning;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setView(TableListTablesView $view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(TableListTables::class, 'Google_Service_Bigquery_TableListTables');
