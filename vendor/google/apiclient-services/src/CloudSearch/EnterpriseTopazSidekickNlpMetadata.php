<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickNlpMetadata extends \Google\Model
{
  
  public $confidence;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
}


class_alias(EnterpriseTopazSidekickNlpMetadata::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickNlpMetadata');
