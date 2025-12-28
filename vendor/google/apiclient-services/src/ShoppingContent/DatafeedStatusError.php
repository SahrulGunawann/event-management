<?php


namespace Google\Service\ShoppingContent;

class DatafeedStatusError extends \Google\Collection
{
  protected $collection_key = 'examples';
  
  public $code;
  
  public $count;
  protected $examplesType = DatafeedStatusExample::class;
  protected $examplesDataType = 'array';
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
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


class_alias(DatafeedStatusError::class, 'Google_Service_ShoppingContent_DatafeedStatusError');
