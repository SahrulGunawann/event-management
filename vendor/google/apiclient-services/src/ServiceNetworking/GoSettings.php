<?php


namespace Google\Service\ServiceNetworking;

class GoSettings extends \Google\Model
{
  protected $commonType = CommonLanguageSettings::class;
  protected $commonDataType = '';
  
  public $renamedServices;

  
  public function setCommon(CommonLanguageSettings $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
  
  public function setRenamedServices($renamedServices)
  {
    $this->renamedServices = $renamedServices;
  }
  
  public function getRenamedServices()
  {
    return $this->renamedServices;
  }
}


class_alias(GoSettings::class, 'Google_Service_ServiceNetworking_GoSettings');
