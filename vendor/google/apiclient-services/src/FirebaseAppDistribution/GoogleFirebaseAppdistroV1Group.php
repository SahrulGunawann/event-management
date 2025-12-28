<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1Group extends \Google\Model
{
  
  public $displayName;
  
  public $inviteLinkCount;
  
  public $name;
  
  public $releaseCount;
  
  public $testerCount;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInviteLinkCount($inviteLinkCount)
  {
    $this->inviteLinkCount = $inviteLinkCount;
  }
  
  public function getInviteLinkCount()
  {
    return $this->inviteLinkCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReleaseCount($releaseCount)
  {
    $this->releaseCount = $releaseCount;
  }
  
  public function getReleaseCount()
  {
    return $this->releaseCount;
  }
  
  public function setTesterCount($testerCount)
  {
    $this->testerCount = $testerCount;
  }
  
  public function getTesterCount()
  {
    return $this->testerCount;
  }
}


class_alias(GoogleFirebaseAppdistroV1Group::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1Group');
