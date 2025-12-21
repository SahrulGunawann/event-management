<?php


namespace Google\Service\DataprocMetastore;

class ErrorDetails extends \Google\Model
{
  
  public $details;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
}


class_alias(ErrorDetails::class, 'Google_Service_DataprocMetastore_ErrorDetails');
