<?php


namespace Google\Service\Integrations;

class EnterpriseCrmLoggingGwsSanitizeOptions extends \Google\Collection
{
  protected $collection_key = 'logType';
  
  public $isAlreadySanitized;
  
  public $logType;
  
  public $privacy;
  
  public $sanitizeType;

  
  public function setIsAlreadySanitized($isAlreadySanitized)
  {
    $this->isAlreadySanitized = $isAlreadySanitized;
  }
  
  public function getIsAlreadySanitized()
  {
    return $this->isAlreadySanitized;
  }
  
  public function setLogType($logType)
  {
    $this->logType = $logType;
  }
  
  public function getLogType()
  {
    return $this->logType;
  }
  
  public function setPrivacy($privacy)
  {
    $this->privacy = $privacy;
  }
  
  public function getPrivacy()
  {
    return $this->privacy;
  }
  
  public function setSanitizeType($sanitizeType)
  {
    $this->sanitizeType = $sanitizeType;
  }
  
  public function getSanitizeType()
  {
    return $this->sanitizeType;
  }
}


class_alias(EnterpriseCrmLoggingGwsSanitizeOptions::class, 'Google_Service_Integrations_EnterpriseCrmLoggingGwsSanitizeOptions');
