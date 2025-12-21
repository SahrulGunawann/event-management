<?php


namespace Google\Service\ToolResults;

class BlankScreen extends \Google\Model
{
  
  public $screenId;

  
  public function setScreenId($screenId)
  {
    $this->screenId = $screenId;
  }
  
  public function getScreenId()
  {
    return $this->screenId;
  }
}


class_alias(BlankScreen::class, 'Google_Service_ToolResults_BlankScreen');
