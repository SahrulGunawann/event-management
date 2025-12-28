<?php


namespace Google\Service\ServiceManagement;

class CppSettings extends \Google\Model
{
  protected $commonType = CommonLanguageSettings::class;
  protected $commonDataType = '';

  
  public function setCommon(CommonLanguageSettings $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
}


class_alias(CppSettings::class, 'Google_Service_ServiceManagement_CppSettings');
