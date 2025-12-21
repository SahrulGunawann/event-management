<?php


namespace Google\Service\CloudAsset;

class ResourceSelector extends \Google\Model
{
  
  public $fullResourceName;

  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
}


class_alias(ResourceSelector::class, 'Google_Service_CloudAsset_ResourceSelector');
