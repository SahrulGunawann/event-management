<?php


namespace Google\Service\Spanner;

class UpdateDatabaseMetadata extends \Google\Model
{
  
  public $cancelTime;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';
  protected $requestType = UpdateDatabaseRequest::class;
  protected $requestDataType = '';

  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setProgress(OperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setRequest(UpdateDatabaseRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(UpdateDatabaseMetadata::class, 'Google_Service_Spanner_UpdateDatabaseMetadata');
