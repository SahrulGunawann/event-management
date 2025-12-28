<?php


namespace Google\Service\Integrations;

class EnterpriseCrmLoggingGwsFieldLimits extends \Google\Collection
{
  protected $collection_key = 'logType';
  
  public $logAction;
  
  public $logType;
  
  public $maxArraySize;
  
  public $maxStringLength;
  
  public $shortenerType;

  
  public function setLogAction($logAction)
  {
    $this->logAction = $logAction;
  }
  
  public function getLogAction()
  {
    return $this->logAction;
  }
  
  public function setLogType($logType)
  {
    $this->logType = $logType;
  }
  
  public function getLogType()
  {
    return $this->logType;
  }
  
  public function setMaxArraySize($maxArraySize)
  {
    $this->maxArraySize = $maxArraySize;
  }
  
  public function getMaxArraySize()
  {
    return $this->maxArraySize;
  }
  
  public function setMaxStringLength($maxStringLength)
  {
    $this->maxStringLength = $maxStringLength;
  }
  
  public function getMaxStringLength()
  {
    return $this->maxStringLength;
  }
  
  public function setShortenerType($shortenerType)
  {
    $this->shortenerType = $shortenerType;
  }
  
  public function getShortenerType()
  {
    return $this->shortenerType;
  }
}


class_alias(EnterpriseCrmLoggingGwsFieldLimits::class, 'Google_Service_Integrations_EnterpriseCrmLoggingGwsFieldLimits');
