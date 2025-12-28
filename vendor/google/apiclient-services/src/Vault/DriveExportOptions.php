<?php


namespace Google\Service\Vault;

class DriveExportOptions extends \Google\Model
{
  
  public $includeAccessInfo;

  
  public function setIncludeAccessInfo($includeAccessInfo)
  {
    $this->includeAccessInfo = $includeAccessInfo;
  }
  
  public function getIncludeAccessInfo()
  {
    return $this->includeAccessInfo;
  }
}


class_alias(DriveExportOptions::class, 'Google_Service_Vault_DriveExportOptions');
