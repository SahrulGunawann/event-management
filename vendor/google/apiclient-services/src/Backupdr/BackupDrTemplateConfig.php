<?php


namespace Google\Service\Backupdr;

class BackupDrTemplateConfig extends \Google\Model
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


class_alias(BackupDrTemplateConfig::class, 'Google_Service_Backupdr_BackupDrTemplateConfig');
