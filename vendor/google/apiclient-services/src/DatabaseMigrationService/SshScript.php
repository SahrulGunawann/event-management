<?php


namespace Google\Service\DatabaseMigrationService;

class SshScript extends \Google\Model
{
  
  public $script;

  
  public function setScript($script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
}


class_alias(SshScript::class, 'Google_Service_DatabaseMigrationService_SshScript');
