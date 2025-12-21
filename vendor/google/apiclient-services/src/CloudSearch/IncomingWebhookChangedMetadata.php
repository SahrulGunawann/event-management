<?php


namespace Google\Service\CloudSearch;

class IncomingWebhookChangedMetadata extends \Google\Model
{
  
  public $incomingWebhookName;
  protected $initiatorIdType = UserId::class;
  protected $initiatorIdDataType = '';
  protected $initiatorProfileType = User::class;
  protected $initiatorProfileDataType = '';
  
  public $obfuscatedIncomingWebhookId;
  
  public $oldIncomingWebhookName;
  
  public $type;

  
  public function setIncomingWebhookName($incomingWebhookName)
  {
    $this->incomingWebhookName = $incomingWebhookName;
  }
  
  public function getIncomingWebhookName()
  {
    return $this->incomingWebhookName;
  }
  
  public function setInitiatorId(UserId $initiatorId)
  {
    $this->initiatorId = $initiatorId;
  }
  
  public function getInitiatorId()
  {
    return $this->initiatorId;
  }
  
  public function setInitiatorProfile(User $initiatorProfile)
  {
    $this->initiatorProfile = $initiatorProfile;
  }
  
  public function getInitiatorProfile()
  {
    return $this->initiatorProfile;
  }
  
  public function setObfuscatedIncomingWebhookId($obfuscatedIncomingWebhookId)
  {
    $this->obfuscatedIncomingWebhookId = $obfuscatedIncomingWebhookId;
  }
  
  public function getObfuscatedIncomingWebhookId()
  {
    return $this->obfuscatedIncomingWebhookId;
  }
  
  public function setOldIncomingWebhookName($oldIncomingWebhookName)
  {
    $this->oldIncomingWebhookName = $oldIncomingWebhookName;
  }
  
  public function getOldIncomingWebhookName()
  {
    return $this->oldIncomingWebhookName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(IncomingWebhookChangedMetadata::class, 'Google_Service_CloudSearch_IncomingWebhookChangedMetadata');
