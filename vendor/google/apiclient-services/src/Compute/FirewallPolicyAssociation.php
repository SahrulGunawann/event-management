<?php


namespace Google\Service\Compute;

class FirewallPolicyAssociation extends \Google\Model
{
  
  public $attachmentTarget;
  
  public $displayName;
  
  public $firewallPolicyId;
  
  public $name;
  
  public $shortName;

  
  public function setAttachmentTarget($attachmentTarget)
  {
    $this->attachmentTarget = $attachmentTarget;
  }
  
  public function getAttachmentTarget()
  {
    return $this->attachmentTarget;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFirewallPolicyId($firewallPolicyId)
  {
    $this->firewallPolicyId = $firewallPolicyId;
  }
  
  public function getFirewallPolicyId()
  {
    return $this->firewallPolicyId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
  }
}


class_alias(FirewallPolicyAssociation::class, 'Google_Service_Compute_FirewallPolicyAssociation');
