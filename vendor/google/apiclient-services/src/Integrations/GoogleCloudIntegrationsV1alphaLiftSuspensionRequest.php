<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaLiftSuspensionRequest extends \Google\Model
{
  
  public $suspensionResult;

  
  public function setSuspensionResult($suspensionResult)
  {
    $this->suspensionResult = $suspensionResult;
  }
  
  public function getSuspensionResult()
  {
    return $this->suspensionResult;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaLiftSuspensionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaLiftSuspensionRequest');
