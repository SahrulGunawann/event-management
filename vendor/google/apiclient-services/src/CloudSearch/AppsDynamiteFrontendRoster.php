<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteFrontendRoster extends \Google\Model
{
  
  public $avatarUrl;
  protected $idType = AppsDynamiteRosterId::class;
  protected $idDataType = '';
  
  public $membershipCount;
  
  public $name;
  
  public $rosterGaiaKey;
  
  public $rosterState;

  
  public function setAvatarUrl($avatarUrl)
  {
    $this->avatarUrl = $avatarUrl;
  }
  
  public function getAvatarUrl()
  {
    return $this->avatarUrl;
  }
  
  public function setId(AppsDynamiteRosterId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMembershipCount($membershipCount)
  {
    $this->membershipCount = $membershipCount;
  }
  
  public function getMembershipCount()
  {
    return $this->membershipCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRosterGaiaKey($rosterGaiaKey)
  {
    $this->rosterGaiaKey = $rosterGaiaKey;
  }
  
  public function getRosterGaiaKey()
  {
    return $this->rosterGaiaKey;
  }
  
  public function setRosterState($rosterState)
  {
    $this->rosterState = $rosterState;
  }
  
  public function getRosterState()
  {
    return $this->rosterState;
  }
}


class_alias(AppsDynamiteFrontendRoster::class, 'Google_Service_CloudSearch_AppsDynamiteFrontendRoster');
