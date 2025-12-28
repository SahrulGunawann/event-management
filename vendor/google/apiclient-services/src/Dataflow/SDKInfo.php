<?php


namespace Google\Service\Dataflow;

class SDKInfo extends \Google\Model
{
  
  public const LANGUAGE_UNKNOWN = 'UNKNOWN';
  
  public const LANGUAGE_JAVA = 'JAVA';
  
  public const LANGUAGE_PYTHON = 'PYTHON';
  
  public const LANGUAGE_GO = 'GO';
  
  public const LANGUAGE_YAML = 'YAML';
  
  public $language;
  
  public $version;

  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SDKInfo::class, 'Google_Service_Dataflow_SDKInfo');
