<?php


namespace Google\Service\ServiceUsage;

class NodeSettings extends \Google\Model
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


class_alias(NodeSettings::class, 'Google_Service_ServiceUsage_NodeSettings');
