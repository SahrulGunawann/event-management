<?php


namespace Google\Service\Backupdr;

class FetchMsComplianceMetadataResponse extends \Google\Model
{
  
  public $isAssuredWorkload;

  
  public function setIsAssuredWorkload($isAssuredWorkload)
  {
    $this->isAssuredWorkload = $isAssuredWorkload;
  }
  
  public function getIsAssuredWorkload()
  {
    return $this->isAssuredWorkload;
  }
}


class_alias(FetchMsComplianceMetadataResponse::class, 'Google_Service_Backupdr_FetchMsComplianceMetadataResponse');
