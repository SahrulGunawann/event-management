<?php


namespace Google\Service\ShoppingContent;

class DatafeedsCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $datafeedType = Datafeed::class;
  protected $datafeedDataType = '';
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
  
  public function setDatafeed(Datafeed $datafeed)
  {
    $this->datafeed = $datafeed;
  }
  
  public function getDatafeed()
  {
    return $this->datafeed;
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


class_alias(DatafeedsCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_DatafeedsCustomBatchResponseEntry');
