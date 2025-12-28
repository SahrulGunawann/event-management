<?php


namespace Google\Service\CloudComposer;

class CheckUpgradeRequest extends \Google\Model
{
  
  public $imageVersion;

  
  public function setImageVersion($imageVersion)
  {
    $this->imageVersion = $imageVersion;
  }
  
  public function getImageVersion()
  {
    return $this->imageVersion;
  }
}


class_alias(CheckUpgradeRequest::class, 'Google_Service_CloudComposer_CheckUpgradeRequest');
