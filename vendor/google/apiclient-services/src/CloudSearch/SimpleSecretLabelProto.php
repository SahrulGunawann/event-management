<?php


namespace Google\Service\CloudSearch;

class SimpleSecretLabelProto extends \Google\Model
{
  
  public $capabilityId;
  
  public $genericLabel;
  
  public $inviteId;
  
  public $type;

  
  public function setCapabilityId($capabilityId)
  {
    $this->capabilityId = $capabilityId;
  }
  
  public function getCapabilityId()
  {
    return $this->capabilityId;
  }
  
  public function setGenericLabel($genericLabel)
  {
    $this->genericLabel = $genericLabel;
  }
  
  public function getGenericLabel()
  {
    return $this->genericLabel;
  }
  
  public function setInviteId($inviteId)
  {
    $this->inviteId = $inviteId;
  }
  
  public function getInviteId()
  {
    return $this->inviteId;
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


class_alias(SimpleSecretLabelProto::class, 'Google_Service_CloudSearch_SimpleSecretLabelProto');
