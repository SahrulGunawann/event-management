<?php


namespace Google\Service\TagManager;

class RevertBuiltInVariableResponse extends \Google\Model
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


class_alias(RevertBuiltInVariableResponse::class, 'Google_Service_TagManager_RevertBuiltInVariableResponse');
