<?php


namespace Google\Service\CloudSearch;

class GSuitePrincipal extends \Google\Model
{
  
  public $gsuiteDomain;
  
  public $gsuiteGroupEmail;
  
  public $gsuiteUserEmail;

  
  public function setGsuiteDomain($gsuiteDomain)
  {
    $this->gsuiteDomain = $gsuiteDomain;
  }
  
  public function getGsuiteDomain()
  {
    return $this->gsuiteDomain;
  }
  
  public function setGsuiteGroupEmail($gsuiteGroupEmail)
  {
    $this->gsuiteGroupEmail = $gsuiteGroupEmail;
  }
  
  public function getGsuiteGroupEmail()
  {
    return $this->gsuiteGroupEmail;
  }
  
  public function setGsuiteUserEmail($gsuiteUserEmail)
  {
    $this->gsuiteUserEmail = $gsuiteUserEmail;
  }
  
  public function getGsuiteUserEmail()
  {
    return $this->gsuiteUserEmail;
  }
}


class_alias(GSuitePrincipal::class, 'Google_Service_CloudSearch_GSuitePrincipal');
