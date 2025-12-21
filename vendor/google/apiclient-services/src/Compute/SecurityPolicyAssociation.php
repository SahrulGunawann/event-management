<?php


namespace Google\Service\Compute;

class SecurityPolicyAssociation extends \Google\Collection
{
  protected $collection_key = 'excludedProjects';
  
  public $attachmentId;
  
  public $displayName;
  
  public $excludedFolders;
  
  public $excludedProjects;
  
  public $name;
  
  public $securityPolicyId;
  
  public $shortName;

  
  public function setAttachmentId($attachmentId)
  {
    $this->attachmentId = $attachmentId;
  }
  
  public function getAttachmentId()
  {
    return $this->attachmentId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExcludedFolders($excludedFolders)
  {
    $this->excludedFolders = $excludedFolders;
  }
  
  public function getExcludedFolders()
  {
    return $this->excludedFolders;
  }
  
  public function setExcludedProjects($excludedProjects)
  {
    $this->excludedProjects = $excludedProjects;
  }
  
  public function getExcludedProjects()
  {
    return $this->excludedProjects;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecurityPolicyId($securityPolicyId)
  {
    $this->securityPolicyId = $securityPolicyId;
  }
  
  public function getSecurityPolicyId()
  {
    return $this->securityPolicyId;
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


class_alias(SecurityPolicyAssociation::class, 'Google_Service_Compute_SecurityPolicyAssociation');
