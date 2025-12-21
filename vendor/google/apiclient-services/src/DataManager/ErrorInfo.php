<?php


namespace Google\Service\DataManager;

class ErrorInfo extends \Google\Collection
{
  protected $collection_key = 'errorCounts';
  protected $errorCountsType = ErrorCount::class;
  protected $errorCountsDataType = 'array';

  
  public function setErrorCounts($errorCounts)
  {
    $this->errorCounts = $errorCounts;
  }
  
  public function getErrorCounts()
  {
    return $this->errorCounts;
  }
}


class_alias(ErrorInfo::class, 'Google_Service_DataManager_ErrorInfo');
