<?php


namespace Google\Service\CloudAsset;

class AssetException extends \Google\Model
{
  
  public const EXCEPTION_TYPE_EXCEPTION_TYPE_UNSPECIFIED = 'EXCEPTION_TYPE_UNSPECIFIED';
  
  public const EXCEPTION_TYPE_TRUNCATION = 'TRUNCATION';
  
  public $details;
  
  public $exceptionType;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setExceptionType($exceptionType)
  {
    $this->exceptionType = $exceptionType;
  }
  
  public function getExceptionType()
  {
    return $this->exceptionType;
  }
}


class_alias(AssetException::class, 'Google_Service_CloudAsset_AssetException');
