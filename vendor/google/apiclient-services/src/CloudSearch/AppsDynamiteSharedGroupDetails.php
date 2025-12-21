<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedGroupDetails extends \Google\Model
{
  
  public $description;
  
  public $guidelines;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGuidelines($guidelines)
  {
    $this->guidelines = $guidelines;
  }
  
  public function getGuidelines()
  {
    return $this->guidelines;
  }
}


class_alias(AppsDynamiteSharedGroupDetails::class, 'Google_Service_CloudSearch_AppsDynamiteSharedGroupDetails');
