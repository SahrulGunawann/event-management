<?php


namespace Google\Service\CloudIAP;

class WorkforceIdentitySettings extends \Google\Collection
{
  protected $collection_key = 'workforcePools';
  protected $oauth2Type = OAuth2::class;
  protected $oauth2DataType = '';
  
  public $workforcePools;

  
  public function setOauth2(OAuth2 $oauth2)
  {
    $this->oauth2 = $oauth2;
  }
  
  public function getOauth2()
  {
    return $this->oauth2;
  }
  
  public function setWorkforcePools($workforcePools)
  {
    $this->workforcePools = $workforcePools;
  }
  
  public function getWorkforcePools()
  {
    return $this->workforcePools;
  }
}


class_alias(WorkforceIdentitySettings::class, 'Google_Service_CloudIAP_WorkforceIdentitySettings');
