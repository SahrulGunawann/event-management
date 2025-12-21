<?php


namespace Google\Service\CloudSearch;

class PropertyDisplayOptions extends \Google\Model
{
  
  public $displayLabel;

  
  public function setDisplayLabel($displayLabel)
  {
    $this->displayLabel = $displayLabel;
  }
  
  public function getDisplayLabel()
  {
    return $this->displayLabel;
  }
}


class_alias(PropertyDisplayOptions::class, 'Google_Service_CloudSearch_PropertyDisplayOptions');
