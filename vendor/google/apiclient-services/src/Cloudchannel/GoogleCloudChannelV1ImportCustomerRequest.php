<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ImportCustomerRequest extends \Google\Model
{
  
  public $authToken;
  
  public $channelPartnerId;
  
  public $cloudIdentityId;
  
  public $customer;
  
  public $domain;
  
  public $overwriteIfExists;
  
  public $primaryAdminEmail;

  
  public function setAuthToken($authToken)
  {
    $this->authToken = $authToken;
  }
  
  public function getAuthToken()
  {
    return $this->authToken;
  }
  
  public function setChannelPartnerId($channelPartnerId)
  {
    $this->channelPartnerId = $channelPartnerId;
  }
  
  public function getChannelPartnerId()
  {
    return $this->channelPartnerId;
  }
  
  public function setCloudIdentityId($cloudIdentityId)
  {
    $this->cloudIdentityId = $cloudIdentityId;
  }
  
  public function getCloudIdentityId()
  {
    return $this->cloudIdentityId;
  }
  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setOverwriteIfExists($overwriteIfExists)
  {
    $this->overwriteIfExists = $overwriteIfExists;
  }
  
  public function getOverwriteIfExists()
  {
    return $this->overwriteIfExists;
  }
  
  public function setPrimaryAdminEmail($primaryAdminEmail)
  {
    $this->primaryAdminEmail = $primaryAdminEmail;
  }
  
  public function getPrimaryAdminEmail()
  {
    return $this->primaryAdminEmail;
  }
}


class_alias(GoogleCloudChannelV1ImportCustomerRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ImportCustomerRequest');
