<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailLoggingSourceLocation extends \Google\Model
{
  
  public $functionName;

  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
  }
}


class_alias(GoogleCloudRetailLoggingSourceLocation::class, 'Google_Service_CloudRetail_GoogleCloudRetailLoggingSourceLocation');
