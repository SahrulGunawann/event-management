<?php


namespace Google\Service\Chromewebstore;

class ItemError extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "errorCode" => "error_code",
        "errorDetail" => "error_detail",
  ];
  
  public $errorCode;
  
  public $errorDetail;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrorDetail($errorDetail)
  {
    $this->errorDetail = $errorDetail;
  }
  
  public function getErrorDetail()
  {
    return $this->errorDetail;
  }
}


class_alias(ItemError::class, 'Google_Service_Chromewebstore_ItemError');
