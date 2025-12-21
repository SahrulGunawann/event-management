<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteIncomingWebhookChangedMetadata extends \Google\Model
{
  
  public $incomingWebhookName;
  protected $initiatorIdType = AppsDynamiteUserId::class;
  protected $initiatorIdDataType = '';
  protected $initiatorProfileType = AppsDynamiteFrontendUser::class;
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
  
  public function setInitiatorId(AppsDynamiteUserId $initiatorId)
  {
    $this->initiatorId = $initiatorId;
  }
  
  public function getInitiatorId()
  {
    return $this->initiatorId;
  }
  
  public function setInitiatorProfile(AppsDynamiteFrontendUser $initiatorProfile)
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


class_alias(AppsDynamiteIncomingWebhookChangedMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteIncomingWebhookChangedMetadata');
