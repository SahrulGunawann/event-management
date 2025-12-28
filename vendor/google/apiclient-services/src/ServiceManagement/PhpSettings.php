<?php


namespace Google\Service\ServiceManagement;

class PhpSettings extends \Google\Model
{
  protected $commonType = CommonLanguageSettings::class;
  protected $commonDataType = '';
  
  public $libraryPackage;

  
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
}


class_alias(PhpSettings::class, 'Google_Service_ServiceManagement_PhpSettings');
