<?php


namespace Google\Service\CloudSearch;

class Principal extends \Google\Model
{
  
  public $groupResourceName;
  protected $gsuitePrincipalType = GSuitePrincipal::class;
  protected $gsuitePrincipalDataType = '';
  
  public $userResourceName;

  
  public function setGroupResourceName($groupResourceName)
  {
    $this->groupResourceName = $groupResourceName;
  }
  
  public function getGroupResourceName()
  {
    return $this->groupResourceName;
  }
  
  public function setGsuitePrincipal(GSuitePrincipal $gsuitePrincipal)
  {
    $this->gsuitePrincipal = $gsuitePrincipal;
  }
  
  public function getGsuitePrincipal()
  {
    return $this->gsuitePrincipal;
  }
  
  public function setUserResourceName($userResourceName)
  {
    $this->userResourceName = $userResourceName;
  }
  
  public function getUserResourceName()
  {
    return $this->userResourceName;
  }
}


class_alias(Principal::class, 'Google_Service_CloudSearch_Principal');
