<?php


namespace Google\Service\Appengine;

class ScriptHandler extends \Google\Model
{
  
  public $scriptPath;

  
  public function setScriptPath($scriptPath)
  {
    $this->scriptPath = $scriptPath;
  }
  
  public function getScriptPath()
  {
    return $this->scriptPath;
  }
}


class_alias(ScriptHandler::class, 'Google_Service_Appengine_ScriptHandler');
