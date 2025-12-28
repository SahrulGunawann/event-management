<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ConversationParticipant extends \Google\Model
{
  
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_HUMAN_AGENT = 'HUMAN_AGENT';
  
  public const ROLE_AUTOMATED_AGENT = 'AUTOMATED_AGENT';
  
  public const ROLE_END_USER = 'END_USER';
  
  public const ROLE_ANY_AGENT = 'ANY_AGENT';
  
  public $dialogflowParticipant;
  
  public $dialogflowParticipantName;
  
  public $obfuscatedExternalUserId;
  
  public $role;
  
  public $userId;

  
  public function setDialogflowParticipant($dialogflowParticipant)
  {
    $this->dialogflowParticipant = $dialogflowParticipant;
  }
  
  public function getDialogflowParticipant()
  {
    return $this->dialogflowParticipant;
  }
  
  public function setDialogflowParticipantName($dialogflowParticipantName)
  {
    $this->dialogflowParticipantName = $dialogflowParticipantName;
  }
  
  public function getDialogflowParticipantName()
  {
    return $this->dialogflowParticipantName;
  }
  
  public function setObfuscatedExternalUserId($obfuscatedExternalUserId)
  {
    $this->obfuscatedExternalUserId = $obfuscatedExternalUserId;
  }
  
  public function getObfuscatedExternalUserId()
  {
    return $this->obfuscatedExternalUserId;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1ConversationParticipant::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ConversationParticipant');
