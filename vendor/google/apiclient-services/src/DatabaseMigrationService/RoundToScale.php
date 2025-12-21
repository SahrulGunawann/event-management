<?php


namespace Google\Service\DatabaseMigrationService;

class RoundToScale extends \Google\Model
{
  
  public $scale;

  
  public function setScale($scale)
  {
    $this->scale = $scale;
  }
  
  public function getScale()
  {
    return $this->scale;
  }
}


class_alias(RoundToScale::class, 'Google_Service_DatabaseMigrationService_RoundToScale');
