<?php


namespace Google\Service\SQLAdmin;

class DemoteContext extends \Google\Model
{
  
  public $kind;
  
  public $sourceRepresentativeInstanceName;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSourceRepresentativeInstanceName($sourceRepresentativeInstanceName)
  {
    $this->sourceRepresentativeInstanceName = $sourceRepresentativeInstanceName;
  }
  
  public function getSourceRepresentativeInstanceName()
  {
    return $this->sourceRepresentativeInstanceName;
  }
}


class_alias(DemoteContext::class, 'Google_Service_SQLAdmin_DemoteContext');
