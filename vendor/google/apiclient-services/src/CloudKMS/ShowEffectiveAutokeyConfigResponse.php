<?php


namespace Google\Service\CloudKMS;

class ShowEffectiveAutokeyConfigResponse extends \Google\Model
{
  
  public $keyProject;

  
  public function setKeyProject($keyProject)
  {
    $this->keyProject = $keyProject;
  }
  
  public function getKeyProject()
  {
    return $this->keyProject;
  }
}


class_alias(ShowEffectiveAutokeyConfigResponse::class, 'Google_Service_CloudKMS_ShowEffectiveAutokeyConfigResponse');
