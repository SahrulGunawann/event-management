<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1Job extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_PENDING = 'STATE_PENDING';
  
  public const STATE_STATE_RUNNING = 'STATE_RUNNING';
  
  public const STATE_STATE_DONE = 'STATE_DONE';
  
  public const STATE_STATE_FAILED = 'STATE_FAILED';
  
  public const STATE_STATE_CANCELLED = 'STATE_CANCELLED';
  
  public $createTime;
  protected $dataflowJobDetailsType = GoogleCloudDatapipelinesV1DataflowJobDetails::class;
  protected $dataflowJobDetailsDataType = '';
  
  public $endTime;
  
  public $id;
  
  public $name;
  
  public $state;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataflowJobDetails(GoogleCloudDatapipelinesV1DataflowJobDetails $dataflowJobDetails)
  {
    $this->dataflowJobDetails = $dataflowJobDetails;
  }
  
  public function getDataflowJobDetails()
  {
    return $this->dataflowJobDetails;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudDatapipelinesV1Job::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1Job');
