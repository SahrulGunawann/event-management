<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2NodeSelector extends \Google\Model
{
  
  public $accelerator;

  
  public function setAccelerator($accelerator)
  {
    $this->accelerator = $accelerator;
  }
  
  public function getAccelerator()
  {
    return $this->accelerator;
  }
}


class_alias(GoogleCloudRunV2NodeSelector::class, 'Google_Service_CloudRun_GoogleCloudRunV2NodeSelector');
