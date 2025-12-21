<?php


namespace Google\Service\DataTransfer;

class ApplicationDataTransfer extends \Google\Collection
{
  protected $collection_key = 'applicationTransferParams';
  
  public $applicationId;
  protected $applicationTransferParamsType = ApplicationTransferParam::class;
  protected $applicationTransferParamsDataType = 'array';
  
  public $applicationTransferStatus;

  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setApplicationTransferParams($applicationTransferParams)
  {
    $this->applicationTransferParams = $applicationTransferParams;
  }
  
  public function getApplicationTransferParams()
  {
    return $this->applicationTransferParams;
  }
  
  public function setApplicationTransferStatus($applicationTransferStatus)
  {
    $this->applicationTransferStatus = $applicationTransferStatus;
  }
  
  public function getApplicationTransferStatus()
  {
    return $this->applicationTransferStatus;
  }
}


class_alias(ApplicationDataTransfer::class, 'Google_Service_DataTransfer_ApplicationDataTransfer');
