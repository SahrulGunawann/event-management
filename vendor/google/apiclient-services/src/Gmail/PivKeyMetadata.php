<?php


namespace Google\Service\Gmail;

class PivKeyMetadata extends \Google\Model
{
  
  public $description;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(PivKeyMetadata::class, 'Google_Service_Gmail_PivKeyMetadata');
