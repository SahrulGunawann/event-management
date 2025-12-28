<?php


namespace Google\Service\OSConfig;

class InventoryZypperPatch extends \Google\Model
{
  
  public $category;
  
  public $patchName;
  
  public $severity;
  
  public $summary;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setPatchName($patchName)
  {
    $this->patchName = $patchName;
  }
  
  public function getPatchName()
  {
    return $this->patchName;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(InventoryZypperPatch::class, 'Google_Service_OSConfig_InventoryZypperPatch');
