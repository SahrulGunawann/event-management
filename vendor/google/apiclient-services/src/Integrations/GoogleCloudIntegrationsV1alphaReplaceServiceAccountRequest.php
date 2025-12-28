<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaReplaceServiceAccountRequest extends \Google\Model
{
  
  public $runAsServiceAccount;

  
  public function setRunAsServiceAccount($runAsServiceAccount)
  {
    $this->runAsServiceAccount = $runAsServiceAccount;
  }
  
  public function getRunAsServiceAccount()
  {
    return $this->runAsServiceAccount;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaReplaceServiceAccountRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaReplaceServiceAccountRequest');
