<?php


namespace Google\Service\Logging;

class Link extends \Google\Model
{
  
  public const LIFECYCLE_STATE_LIFECYCLE_STATE_UNSPECIFIED = 'LIFECYCLE_STATE_UNSPECIFIED';
  
  public const LIFECYCLE_STATE_ACTIVE = 'ACTIVE';
  
  public const LIFECYCLE_STATE_DELETE_REQUESTED = 'DELETE_REQUESTED';
  
  public const LIFECYCLE_STATE_UPDATING = 'UPDATING';
  
  public const LIFECYCLE_STATE_CREATING = 'CREATING';
  
  public const LIFECYCLE_STATE_FAILED = 'FAILED';
  protected $bigqueryDatasetType = BigQueryDataset::class;
  protected $bigqueryDatasetDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $lifecycleState;
  
  public $name;

  
  public function setBigqueryDataset(BigQueryDataset $bigqueryDataset)
  {
    $this->bigqueryDataset = $bigqueryDataset;
  }
  
  public function getBigqueryDataset()
  {
    return $this->bigqueryDataset;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLifecycleState($lifecycleState)
  {
    $this->lifecycleState = $lifecycleState;
  }
  
  public function getLifecycleState()
  {
    return $this->lifecycleState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Link::class, 'Google_Service_Logging_Link');
