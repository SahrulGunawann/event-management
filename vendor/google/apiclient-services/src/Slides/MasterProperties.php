<?php


namespace Google\Service\Slides;

class MasterProperties extends \Google\Model
{
  
  public $displayName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(MasterProperties::class, 'Google_Service_Slides_MasterProperties');
