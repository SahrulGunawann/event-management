<?php


namespace Google\Service\Appengine;

class ExportAppImageRequest extends \Google\Model
{
  
  public $destinationRepository;
  
  public $serviceAccount;

  
  public function setDestinationRepository($destinationRepository)
  {
    $this->destinationRepository = $destinationRepository;
  }
  
  public function getDestinationRepository()
  {
    return $this->destinationRepository;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(ExportAppImageRequest::class, 'Google_Service_Appengine_ExportAppImageRequest');
