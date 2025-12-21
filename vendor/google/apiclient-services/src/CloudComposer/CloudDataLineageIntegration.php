<?php


namespace Google\Service\CloudComposer;

class CloudDataLineageIntegration extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(CloudDataLineageIntegration::class, 'Google_Service_CloudComposer_CloudDataLineageIntegration');
