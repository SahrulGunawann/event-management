<?php


namespace Google\Service\SASPortalTesting;

class SasPortalStatus extends \Google\Collection
{
  protected $collection_key = 'details';
  
  public $code;
  
  public $details;
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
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


class_alias(SasPortalStatus::class, 'Google_Service_SASPortalTesting_SasPortalStatus');
