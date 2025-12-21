<?php


namespace Google\Service\DatabaseMigrationService;

class TcpProxyScript extends \Google\Model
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


class_alias(TcpProxyScript::class, 'Google_Service_DatabaseMigrationService_TcpProxyScript');
