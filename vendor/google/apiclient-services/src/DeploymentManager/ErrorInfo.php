<?php


namespace Google\Service\DeploymentManager;

class ErrorInfo extends \Google\Model
{
  
  public $domain;
  
  public $metadatas;
  
  public $reason;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setMetadatas($metadatas)
  {
    $this->metadatas = $metadatas;
  }
  
  public function getMetadatas()
  {
    return $this->metadatas;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(ErrorInfo::class, 'Google_Service_DeploymentManager_ErrorInfo');
