<?php


namespace Google\Service\ToolResults;

class CrashDialogError extends \Google\Model
{
  
  public $crashPackage;

  
  public function setCrashPackage($crashPackage)
  {
    $this->crashPackage = $crashPackage;
  }
  
  public function getCrashPackage()
  {
    return $this->crashPackage;
  }
}


class_alias(CrashDialogError::class, 'Google_Service_ToolResults_CrashDialogError');
