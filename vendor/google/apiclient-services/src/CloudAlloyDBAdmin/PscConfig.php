<?php


namespace Google\Service\CloudAlloyDBAdmin;

class PscConfig extends \Google\Model
{
  
  public $pscEnabled;
  
  public $serviceOwnedProjectNumber;

  
  public function setPscEnabled($pscEnabled)
  {
    $this->pscEnabled = $pscEnabled;
  }
  
  public function getPscEnabled()
  {
    return $this->pscEnabled;
  }
  
  public function setServiceOwnedProjectNumber($serviceOwnedProjectNumber)
  {
    $this->serviceOwnedProjectNumber = $serviceOwnedProjectNumber;
  }
  
  public function getServiceOwnedProjectNumber()
  {
    return $this->serviceOwnedProjectNumber;
  }
}


class_alias(PscConfig::class, 'Google_Service_CloudAlloyDBAdmin_PscConfig');
