<?php


namespace Google\Service\OracleDatabase;

class PluggableDatabaseConnectionStrings extends \Google\Model
{
  
  public $allConnectionStrings;
  
  public $pdbDefault;
  
  public $pdbIpDefault;

  
  public function setAllConnectionStrings($allConnectionStrings)
  {
    $this->allConnectionStrings = $allConnectionStrings;
  }
  
  public function getAllConnectionStrings()
  {
    return $this->allConnectionStrings;
  }
  
  public function setPdbDefault($pdbDefault)
  {
    $this->pdbDefault = $pdbDefault;
  }
  
  public function getPdbDefault()
  {
    return $this->pdbDefault;
  }
  
  public function setPdbIpDefault($pdbIpDefault)
  {
    $this->pdbIpDefault = $pdbIpDefault;
  }
  
  public function getPdbIpDefault()
  {
    return $this->pdbIpDefault;
  }
}


class_alias(PluggableDatabaseConnectionStrings::class, 'Google_Service_OracleDatabase_PluggableDatabaseConnectionStrings');
