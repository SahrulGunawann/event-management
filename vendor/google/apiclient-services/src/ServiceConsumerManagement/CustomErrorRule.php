<?php


namespace Google\Service\ServiceConsumerManagement;

class CustomErrorRule extends \Google\Model
{
  
  public $isErrorType;
  
  public $selector;

  
  public function setIsErrorType($isErrorType)
  {
    $this->isErrorType = $isErrorType;
  }
  
  public function getIsErrorType()
  {
    return $this->isErrorType;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(CustomErrorRule::class, 'Google_Service_ServiceConsumerManagement_CustomErrorRule');
