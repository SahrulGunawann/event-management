<?php


namespace Google\Service\Appengine;

class DebugInstanceRequest extends \Google\Model
{
  
  public $sshKey;

  
  public function setSshKey($sshKey)
  {
    $this->sshKey = $sshKey;
  }
  
  public function getSshKey()
  {
    return $this->sshKey;
  }
}


class_alias(DebugInstanceRequest::class, 'Google_Service_Appengine_DebugInstanceRequest');
