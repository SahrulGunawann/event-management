<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSuspensionApprovalConfig extends \Google\Collection
{
  protected $collection_key = 'emailAddresses';
  
  public $customMessage;
  
  public $emailAddresses;
  protected $expirationType = GoogleCloudIntegrationsV1alphaSuspensionApprovalExpiration::class;
  protected $expirationDataType = '';

  
  public function setCustomMessage($customMessage)
  {
    $this->customMessage = $customMessage;
  }
  
  public function getCustomMessage()
  {
    return $this->customMessage;
  }
  
  public function setEmailAddresses($emailAddresses)
  {
    $this->emailAddresses = $emailAddresses;
  }
  
  public function getEmailAddresses()
  {
    return $this->emailAddresses;
  }
  
  public function setExpiration(GoogleCloudIntegrationsV1alphaSuspensionApprovalExpiration $expiration)
  {
    $this->expiration = $expiration;
  }
  
  public function getExpiration()
  {
    return $this->expiration;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSuspensionApprovalConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSuspensionApprovalConfig');
