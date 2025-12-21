<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionPurchasesAcknowledgeRequest extends \Google\Model
{
  
  public $developerPayload;
  protected $externalAccountIdsType = ExternalAccountIds::class;
  protected $externalAccountIdsDataType = '';

  
  public function setDeveloperPayload($developerPayload)
  {
    $this->developerPayload = $developerPayload;
  }
  
  public function getDeveloperPayload()
  {
    return $this->developerPayload;
  }
  
  public function setExternalAccountIds(ExternalAccountIds $externalAccountIds)
  {
    $this->externalAccountIds = $externalAccountIds;
  }
  
  public function getExternalAccountIds()
  {
    return $this->externalAccountIds;
  }
}


class_alias(SubscriptionPurchasesAcknowledgeRequest::class, 'Google_Service_AndroidPublisher_SubscriptionPurchasesAcknowledgeRequest');
