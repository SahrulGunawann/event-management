<?php


namespace Google\Service\AccessApproval;

class ResourceProperties extends \Google\Model
{
  
  public $excludesDescendants;

  
  public function setExcludesDescendants($excludesDescendants)
  {
    $this->excludesDescendants = $excludesDescendants;
  }
  
  public function getExcludesDescendants()
  {
    return $this->excludesDescendants;
  }
}


class_alias(ResourceProperties::class, 'Google_Service_AccessApproval_ResourceProperties');
