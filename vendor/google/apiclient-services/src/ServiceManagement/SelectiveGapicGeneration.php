<?php


namespace Google\Service\ServiceManagement;

class SelectiveGapicGeneration extends \Google\Collection
{
  protected $collection_key = 'methods';
  
  public $generateOmittedAsInternal;
  
  public $methods;

  
  public function setGenerateOmittedAsInternal($generateOmittedAsInternal)
  {
    $this->generateOmittedAsInternal = $generateOmittedAsInternal;
  }
  
  public function getGenerateOmittedAsInternal()
  {
    return $this->generateOmittedAsInternal;
  }
  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
}


class_alias(SelectiveGapicGeneration::class, 'Google_Service_ServiceManagement_SelectiveGapicGeneration');
