<?php


namespace Google\Service\Dataflow;

class ValidateResponse extends \Google\Model
{
  
  public $errorMessage;
  protected $queryInfoType = QueryInfo::class;
  protected $queryInfoDataType = '';
  public $queryInfo;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setQueryInfo(QueryInfo $queryInfo)
  {
    $this->queryInfo = $queryInfo;
  }
  
  public function getQueryInfo()
  {
    return $this->queryInfo;
  }
}


class_alias(ValidateResponse::class, 'Google_Service_Dataflow_ValidateResponse');
