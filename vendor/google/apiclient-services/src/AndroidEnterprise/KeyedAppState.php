<?php


namespace Google\Service\AndroidEnterprise;

class KeyedAppState extends \Google\Model
{
  public const SEVERITY_severityUnknown = 'severityUnknown';
  public const SEVERITY_severityInfo = 'severityInfo';
  public const SEVERITY_severityError = 'severityError';
  
  public $data;
  
  public $key;
  
  public $message;
  
  public $severity;
  
  public $stateTimestampMillis;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setStateTimestampMillis($stateTimestampMillis)
  {
    $this->stateTimestampMillis = $stateTimestampMillis;
  }
  
  public function getStateTimestampMillis()
  {
    return $this->stateTimestampMillis;
  }
}


class_alias(KeyedAppState::class, 'Google_Service_AndroidEnterprise_KeyedAppState');
