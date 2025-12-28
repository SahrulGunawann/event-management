<?php


namespace Google\Service\DisplayVideo;

class IntegrationDetails extends \Google\Model
{
  
  public $details;
  
  public $integrationCode;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setIntegrationCode($integrationCode)
  {
    $this->integrationCode = $integrationCode;
  }
  
  public function getIntegrationCode()
  {
    return $this->integrationCode;
  }
}


class_alias(IntegrationDetails::class, 'Google_Service_DisplayVideo_IntegrationDetails');
