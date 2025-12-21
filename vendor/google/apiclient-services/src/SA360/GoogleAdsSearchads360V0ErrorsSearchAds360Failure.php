<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ErrorsSearchAds360Failure extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = GoogleAdsSearchads360V0ErrorsSearchAds360Error::class;
  protected $errorsDataType = 'array';
  
  public $requestId;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleAdsSearchads360V0ErrorsSearchAds360Failure::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ErrorsSearchAds360Failure');
