<?php


namespace Google\Service\ServiceConsumerManagement;

class JavaSettings extends \Google\Model
{
  protected $commonType = CommonLanguageSettings::class;
  protected $commonDataType = '';
  
  public $libraryPackage;
  
  public $serviceClassNames;

  
  public function setCommon(CommonLanguageSettings $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
  
  public function setLibraryPackage($libraryPackage)
  {
    $this->libraryPackage = $libraryPackage;
  }
  
  public function getLibraryPackage()
  {
    return $this->libraryPackage;
  }
  
  public function setServiceClassNames($serviceClassNames)
  {
    $this->serviceClassNames = $serviceClassNames;
  }
  
  public function getServiceClassNames()
  {
    return $this->serviceClassNames;
  }
}


class_alias(JavaSettings::class, 'Google_Service_ServiceConsumerManagement_JavaSettings');
