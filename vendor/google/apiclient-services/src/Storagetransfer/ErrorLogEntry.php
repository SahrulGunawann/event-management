<?php


namespace Google\Service\Storagetransfer;

class ErrorLogEntry extends \Google\Collection
{
  protected $collection_key = 'errorDetails';
  
  public $errorDetails;
  
  public $url;

  
  public function setErrorDetails($errorDetails)
  {
    $this->errorDetails = $errorDetails;
  }
  
  public function getErrorDetails()
  {
    return $this->errorDetails;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ErrorLogEntry::class, 'Google_Service_Storagetransfer_ErrorLogEntry');
