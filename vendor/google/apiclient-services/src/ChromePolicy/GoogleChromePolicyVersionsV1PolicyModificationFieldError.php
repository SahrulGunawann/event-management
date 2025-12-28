<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1PolicyModificationFieldError extends \Google\Model
{
  
  public $error;
  
  public $field;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(GoogleChromePolicyVersionsV1PolicyModificationFieldError::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1PolicyModificationFieldError');
