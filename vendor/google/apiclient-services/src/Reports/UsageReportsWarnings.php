<?php


namespace Google\Service\Reports;

class UsageReportsWarnings extends \Google\Collection
{
  protected $collection_key = 'data';
  
  public $code;
  protected $dataType = UsageReportsWarningsData::class;
  protected $dataDataType = 'array';
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(UsageReportsWarnings::class, 'Google_Service_Reports_UsageReportsWarnings');
