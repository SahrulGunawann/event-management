<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSwitchVariableMaskingRequest extends \Google\Model
{
  
  public $enableVariableMasking;

  
  public function setEnableVariableMasking($enableVariableMasking)
  {
    $this->enableVariableMasking = $enableVariableMasking;
  }
  
  public function getEnableVariableMasking()
  {
    return $this->enableVariableMasking;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSwitchVariableMaskingRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSwitchVariableMaskingRequest');
