<?php


namespace Google\Service\TagManager;

class SetupTag extends \Google\Model
{
  
  public $stopOnSetupFailure;
  
  public $tagName;

  
  public function setStopOnSetupFailure($stopOnSetupFailure)
  {
    $this->stopOnSetupFailure = $stopOnSetupFailure;
  }
  
  public function getStopOnSetupFailure()
  {
    return $this->stopOnSetupFailure;
  }
  
  public function setTagName($tagName)
  {
    $this->tagName = $tagName;
  }
  
  public function getTagName()
  {
    return $this->tagName;
  }
}


class_alias(SetupTag::class, 'Google_Service_TagManager_SetupTag');
