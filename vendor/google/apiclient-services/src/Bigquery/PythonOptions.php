<?php


namespace Google\Service\Bigquery;

class PythonOptions extends \Google\Collection
{
  protected $collection_key = 'packages';
  
  public $entryPoint;
  
  public $packages;

  
  public function setEntryPoint($entryPoint)
  {
    $this->entryPoint = $entryPoint;
  }
  
  public function getEntryPoint()
  {
    return $this->entryPoint;
  }
  
  public function setPackages($packages)
  {
    $this->packages = $packages;
  }
  
  public function getPackages()
  {
    return $this->packages;
  }
}


class_alias(PythonOptions::class, 'Google_Service_Bigquery_PythonOptions');
