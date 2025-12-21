<?php


namespace Google\Service\ServiceManagement;

class RubySettings extends \Google\Model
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


class_alias(RubySettings::class, 'Google_Service_ServiceManagement_RubySettings');
