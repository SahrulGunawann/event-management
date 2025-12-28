<?php


namespace Google\Service\BigtableAdmin;

class CreateClusterMetadata extends \Google\Model
{
  
  public $finishTime;
  protected $originalRequestType = CreateClusterRequest::class;
  protected $originalRequestDataType = '';
  
  public $requestTime;
  protected $tablesType = TableProgress::class;
  protected $tablesDataType = 'map';

  
  public function setFinishTime($finishTime)
  {
    $this->finishTime = $finishTime;
  }
  
  public function getFinishTime()
  {
    return $this->finishTime;
  }
  
  public function setOriginalRequest(CreateClusterRequest $originalRequest)
  {
    $this->originalRequest = $originalRequest;
  }
  
  public function getOriginalRequest()
  {
    return $this->originalRequest;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
}


class_alias(CreateClusterMetadata::class, 'Google_Service_BigtableAdmin_CreateClusterMetadata');
