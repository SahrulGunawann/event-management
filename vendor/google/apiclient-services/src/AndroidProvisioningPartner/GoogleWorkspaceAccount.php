<?php


namespace Google\Service\AndroidProvisioningPartner;

class GoogleWorkspaceAccount extends \Google\Collection
{
  protected $collection_key = 'preProvisioningTokens';
  
  public $customerId;
  
  public $preProvisioningTokens;

  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
  
  public function setPreProvisioningTokens($preProvisioningTokens)
  {
    $this->preProvisioningTokens = $preProvisioningTokens;
  }
  
  public function getPreProvisioningTokens()
  {
    return $this->preProvisioningTokens;
  }
}


class_alias(GoogleWorkspaceAccount::class, 'Google_Service_AndroidProvisioningPartner_GoogleWorkspaceAccount');
