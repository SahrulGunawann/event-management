<?php


namespace Google\Service\Gmail;

class ImapSettings extends \Google\Model
{
  
  public const EXPUNGE_BEHAVIOR_expungeBehaviorUnspecified = 'expungeBehaviorUnspecified';
  
  public const EXPUNGE_BEHAVIOR_archive = 'archive';
  
  public const EXPUNGE_BEHAVIOR_trash = 'trash';
  
  public const EXPUNGE_BEHAVIOR_deleteForever = 'deleteForever';
  
  public $autoExpunge;
  
  public $enabled;
  
  public $expungeBehavior;
  
  public $maxFolderSize;

  
  public function setAutoExpunge($autoExpunge)
  {
    $this->autoExpunge = $autoExpunge;
  }
  
  public function getAutoExpunge()
  {
    return $this->autoExpunge;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setExpungeBehavior($expungeBehavior)
  {
    $this->expungeBehavior = $expungeBehavior;
  }
  
  public function getExpungeBehavior()
  {
    return $this->expungeBehavior;
  }
  
  public function setMaxFolderSize($maxFolderSize)
  {
    $this->maxFolderSize = $maxFolderSize;
  }
  
  public function getMaxFolderSize()
  {
    return $this->maxFolderSize;
  }
}


class_alias(ImapSettings::class, 'Google_Service_Gmail_ImapSettings');
