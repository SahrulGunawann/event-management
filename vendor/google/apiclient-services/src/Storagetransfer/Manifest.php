<?php


namespace Google\Service\Storagetransfer;

class Manifest extends \Google\Model
{
  
  public $manifestLocation;
  
  public $root;

  
  public function setManifestLocation($manifestLocation)
  {
    $this->manifestLocation = $manifestLocation;
  }
  
  public function getManifestLocation()
  {
    return $this->manifestLocation;
  }
  
  public function setRoot($root)
  {
    $this->root = $root;
  }
  
  public function getRoot()
  {
    return $this->root;
  }
}


class_alias(Manifest::class, 'Google_Service_Storagetransfer_Manifest');
