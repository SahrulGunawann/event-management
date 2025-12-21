<?php


namespace Google\Service\ServiceUsage;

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


class_alias(CppSettings::class, 'Google_Service_ServiceUsage_CppSettings');
