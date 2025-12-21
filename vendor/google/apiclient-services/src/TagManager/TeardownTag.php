<?php


namespace Google\Service\TagManager;

class TeardownTag extends \Google\Model
{
  
  public $stopTeardownOnFailure;
  
  public $tagName;

  
  public function setStopTeardownOnFailure($stopTeardownOnFailure)
  {
    $this->stopTeardownOnFailure = $stopTeardownOnFailure;
  }
  
  public function getStopTeardownOnFailure()
  {
    return $this->stopTeardownOnFailure;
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


class_alias(TeardownTag::class, 'Google_Service_TagManager_TeardownTag');
