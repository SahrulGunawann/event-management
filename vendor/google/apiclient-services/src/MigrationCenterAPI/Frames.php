<?php


namespace Google\Service\MigrationCenterAPI;

class Frames extends \Google\Collection
{
  protected $collection_key = 'framesData';
  protected $framesDataType = AssetFrame::class;
  protected $framesDataDataType = 'array';

  
  public function setFramesData($framesData)
  {
    $this->framesData = $framesData;
  }
  
  public function getFramesData()
  {
    return $this->framesData;
  }
}


class_alias(Frames::class, 'Google_Service_MigrationCenterAPI_Frames');
