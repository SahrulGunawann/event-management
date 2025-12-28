<?php


namespace Google\Service\ShoppingContent;

class DatafeedstatusesCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $datafeedStatusType = DatafeedStatus::class;
  protected $datafeedStatusDataType = '';
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setDatafeedStatus(DatafeedStatus $datafeedStatus)
  {
    $this->datafeedStatus = $datafeedStatus;
  }
  
  public function getDatafeedStatus()
  {
    return $this->datafeedStatus;
  }
  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(DatafeedstatusesCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_DatafeedstatusesCustomBatchResponseEntry');
