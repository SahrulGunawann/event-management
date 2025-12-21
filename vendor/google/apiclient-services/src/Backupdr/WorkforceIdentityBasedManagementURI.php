<?php


namespace Google\Service\Backupdr;

class WorkforceIdentityBasedManagementURI extends \Google\Model
{
  
  public $firstPartyManagementUri;
  
  public $thirdPartyManagementUri;

  
  public function setFirstPartyManagementUri($firstPartyManagementUri)
  {
    $this->firstPartyManagementUri = $firstPartyManagementUri;
  }
  
  public function getFirstPartyManagementUri()
  {
    return $this->firstPartyManagementUri;
  }
  
  public function setThirdPartyManagementUri($thirdPartyManagementUri)
  {
    $this->thirdPartyManagementUri = $thirdPartyManagementUri;
  }
  
  public function getThirdPartyManagementUri()
  {
    return $this->thirdPartyManagementUri;
  }
}


class_alias(WorkforceIdentityBasedManagementURI::class, 'Google_Service_Backupdr_WorkforceIdentityBasedManagementURI');
