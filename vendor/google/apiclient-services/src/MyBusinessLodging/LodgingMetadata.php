<?php


namespace Google\Service\MyBusinessLodging;

class LodgingMetadata extends \Google\Model
{
  
  public $updateTime;

  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(LodgingMetadata::class, 'Google_Service_MyBusinessLodging_LodgingMetadata');
