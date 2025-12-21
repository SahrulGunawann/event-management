<?php


namespace Google\Service\Storagetransfer;

class TransferManifest extends \Google\Model
{
  
  public $location;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(TransferManifest::class, 'Google_Service_Storagetransfer_TransferManifest');
