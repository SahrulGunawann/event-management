<?php


namespace Google\Service\ServiceConsumerManagement;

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


class_alias(RubySettings::class, 'Google_Service_ServiceConsumerManagement_RubySettings');
